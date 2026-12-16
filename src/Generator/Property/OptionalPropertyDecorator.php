<?php
declare(strict_types=1);

namespace Helmich\Schema2Class\Generator\Property;

use Composer\Semver\Semver;
use Helmich\Schema2Class\Generator\Nullability;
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
     * @return bool
     */
    public function isComplex(): bool
    {
        return $this->inner->isComplex();
    }

    public function isNullable(): bool
    {
        return $this->inner->isNullable();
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
        $inner = $this->inner->convertJSONToType($inputVarName, $object);

        $default    = isset($this->schema()["default"]) ? $this->schema()["default"] : null;
        $defaultExp = rtrim($this->formatValue($default)->generate(), ";");

        $accessor = $object ? "\${$inputVarName}->{'$key'}" : "\${$inputVarName}['$key']";

        // For nullable properties, an explicit null must be kept (and not be replaced
        // with the default value); the inner property maps null values itself.
        $guard = $this->inner->isNullable() ? Nullability::keyExistsExpr($key, $inputVarName, $object) : "isset($accessor)";

        return "\${$name} = {$defaultExp};\nif ({$guard}) {\n" . $this->indentCode($inner, 1) . "\n}";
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
            return Nullability::typeContainsNull($inner) ? $inner : "{$inner}|null";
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

            // Nullable properties handle null and unset values themselves (see PropertyInterface::isNullable()).
            if ($this->inner->isNullable()) {
                return $inner;
            }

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
