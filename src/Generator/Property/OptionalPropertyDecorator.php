<?php
declare(strict_types=1);

namespace Helmich\Schema2Class\Generator\Property;

use Composer\Semver\Semver;
use Helmich\Schema2Class\Generator\SchemaToClass;
use Laminas\Code\Generator\PropertyValueGenerator;

class OptionalPropertyDecorator implements PropertyInterface
{
    use CodeFormatting;

    private string $key;

    private PropertyInterface $inner;

    private bool $distinguishNullFromUnset;

    /**
     * OptionalPropertyDecorator constructor.
     * @param string            $key
     * @param PropertyInterface $inner
     * @param bool              $distinguishNullFromUnset Set for nullable properties (without default value)
     *                                                    that are declared as typed PHP properties. These are
     *                                                    left uninitialized while not set, so that an explicit
     *                                                    `null` can be told apart from an absent value.
     */
    public function __construct(string $key, PropertyInterface $inner, bool $distinguishNullFromUnset = false)
    {
        $this->key                      = $key;
        $this->inner                    = $inner;
        $this->distinguishNullFromUnset = $distinguishNullFromUnset;
    }

    /**
     * Tests if this property tells an explicit `null` apart from an absent value.
     * In this case, the property is left uninitialized while not set (instead of
     * being initialized with `null`).
     */
    public function distinguishesNullFromUnset(): bool
    {
        return $this->distinguishNullFromUnset;
    }

    /**
     * Returns the inner property without its nullability; used in places in
     * which the value is already known to be not null (like `isset()` guards).
     */
    private function nonNullInner(): PropertyInterface
    {
        return $this->inner instanceof NullablePropertyDecorator ? $this->inner->unwrap() : $this->inner;
    }

    /**
     * @return bool
     */
    public function isComplex(): bool
    {
        return $this->inner->isComplex();
    }

    /**
     * @param array $schema
     * @return bool
     */
    public static function canHandleSchema(array $schema): bool
    {
        return false;
    }

    /**
     * @param string $inputVarName
     * @param bool $object
     * @return string
     */
    public function convertJSONToType(string $inputVarName = 'input', bool $object = false): string
    {
        $key   = $this->key;
        $name  = $this->inner->name();
        $inner = $this->nonNullInner()->convertJSONToType($inputVarName, $object);

        $default    = isset($this->schema()["default"]) ? $this->schema()["default"] : null;
        $defaultExp = rtrim($this->formatValue($default)->generate(), ";");

        $accessor = $object ? "\${$inputVarName}->{'$key'}" : "\${$inputVarName}['$key']";

        $code = "\${$name} = {$defaultExp};\nif (isset($accessor)) {\n" . $this->indentCode($inner, 1) . "\n}";

        // An explicit null must not be replaced with the default value.
        if ($default !== null && $this->inner instanceof NullablePropertyDecorator) {
            $code .= " elseif (" . self::keyExistsExpr($key, $inputVarName, $object) . ") {\n    \${$name} = null;\n}";
        }

        return $code;
    }

    /**
     * Builds an expression testing if the input contains a key (even if its value is null).
     */
    public static function keyExistsExpr(string $key, string $inputVarName, bool $object): string
    {
        $keyStr = var_export($key, true);
        return $object ? "property_exists(\${$inputVarName}, {$keyStr})" : "array_key_exists({$keyStr}, \${$inputVarName})";
    }

    /**
     * @param string $outputVarName
     * @return string
     */
    public function convertTypeToJSON(string $outputVarName = 'output'): string
    {
        $name  = $this->inner->name();
        $inner = $this->inner->convertTypeToJSON($outputVarName);

        // Properties with a default value are declared non-nullable and initialized
        // with their default, so isset() on them would always be true.
        if (isset($this->schema()["default"])) {
            return $inner;
        }

        // Uninitialized properties are not contained in get_object_vars(), while
        // properties that were explicitly set to null are.
        if ($this->distinguishNullFromUnset) {
            $nameStr = var_export($name, true);
            return "if (array_key_exists({$nameStr}, get_object_vars(\$this))) {\n" . $this->indentCode($inner, 1) . "\n}";
        }

        $inner = $this->nonNullInner()->convertTypeToJSON($outputVarName);
        return "if (isset(\$this->{$name})) {\n" . $this->indentCode($inner, 1) . "\n}";
    }

    /**
     * @param SchemaToClass $generator
     * @return void
     */
    public function generateSubTypes(SchemaToClass $generator): void
    {
        $this->inner->generateSubTypes($generator);
    }

    /**
     * @return string
     */
    public function typeAnnotation(): string
    {
        $inner = $this->inner->typeAnnotation();
        if (!str_contains($inner, "|null")) {
            $inner .= "|null";
        }

        return $inner;
    }

    /**
     * @param $phpVersion
     * @return string|null
     */
    public function typeHint(string $phpVersion): ?string
    {
        $inner = $this->inner->typeHint($phpVersion);

        if (Semver::satisfies($phpVersion, "<7.0")) {
            return $inner;
        }

        if ($inner === null) {
            return null;
        }

        if (Semver::satisfies($phpVersion, ">=8.0") && str_contains($inner, "|")) {
            return NullablePropertyDecorator::containsNull($inner) ? $inner : "{$inner}|null";
        }

        if (Semver::satisfies($phpVersion, ">=7.1.0") && strpos($inner, "?") !== 0) {
            if ($inner === "mixed" || $inner === "null") {
                return $inner;
            }

            $inner = "?" . $inner;
        }

        return $inner;
    }

    /**
     * @return string|null
     */
    public function cloneProperty(): ?string
    {
        $name  = $this->name();
        $inner = $this->inner->cloneProperty();

        if ($inner !== null) {
            // See convertTypeToJSON(): properties with a default value are always set.
            if (isset($this->schema()["default"])) {
                return $inner;
            }

            $inner = $this->nonNullInner()->cloneProperty() ?? $inner;

            return "if (isset(\$this->{$name})) {\n" . $this->indentCode($inner, 1) . "\n}";
        }

        return null;
    }

    /**
     * @return array
     */
    public function schema(): array
    {
        return $this->inner->schema();
    }

    /**
     * @return string
     */
    public function key(): string
    {
        return $this->inner->key();
    }

    public function name(): string
    {
        return $this->inner->name();
    }

    /**
     * @return PropertyInterface
     */
    public function unwrap(): PropertyInterface
    {
        return $this->inner;
    }

    public function generateTypeAssertionExpr(string $expr): string
    {
        return "(({$expr}) === null) || ({$this->inner->generateTypeAssertionExpr($expr)})";
    }

    public function generateInputAssertionExpr(string $expr): string
    {
        return "(({$expr}) === null) || ({$this->inner->generateInputAssertionExpr($expr)})";
    }

    public function generateInputMappingExpr(string $expr, bool $asserted = false): string
    {
        $inner = $this->inner->generateInputMappingExpr($expr);
        return "({$expr} !== null) ? ({$inner}) : null";
    }

    public function generateOutputMappingExpr(string $expr): string
    {
        $inner = $this->inner->generateOutputMappingExpr($expr);
        return "({$expr} !== null) ? ({$inner}) : null";
    }

    public function generateCloneExpr(string $expr): string
    {
        return "isset({$expr}) ? (clone {$expr}) : null";
    }

    public function formatValue(mixed $value): PropertyValueGenerator
    {
        return $this->inner->formatValue($value);
    }

}
