<?php
declare(strict_types=1);

namespace Helmich\Schema2Class\Generator\Property;

use Composer\Semver\Semver;
use Helmich\Schema2Class\Generator\Nullability;
use Helmich\Schema2Class\Generator\SchemaToClass;
use Laminas\Code\Generator\PropertyValueGenerator;

/**
 * Decorates a property whose schema allows `null` in addition to the values
 * described by the inner property (see Nullability for the supported ways of
 * declaring this). The PHP type of the property becomes nullable, and `null`
 * is passed through as-is when mapping from and to JSON.
 */
class NullablePropertyDecorator implements PropertyInterface
{
    use CodeFormatting;

    private string $key;

    private PropertyInterface $inner;

    public function __construct(string $key, PropertyInterface $inner)
    {
        $this->key   = $key;
        $this->inner = $inner;
    }

    public static function canHandleSchema(array $schema): bool
    {
        return false;
    }

    public function isComplex(): bool
    {
        return $this->inner->isComplex();
    }

    public function schema(): array
    {
        return $this->inner->schema();
    }

    public function key(): string
    {
        return $this->inner->key();
    }

    public function name(): string
    {
        return $this->inner->name();
    }

    public function isNullable(): bool
    {
        return true;
    }

    public function convertJSONToType(string $inputVarName = 'input', bool $object = false): string
    {
        $keyStr   = var_export($this->key, true);
        $accessor = $object ? "\${$inputVarName}->{{$keyStr}}" : "\${$inputVarName}[{$keyStr}]";
        $inner    = $this->inner->convertJSONToType($inputVarName, $object);

        // Values that are taken over as-is need no null check.
        if ($this->inner->generateInputMappingExpr($accessor) === $accessor) {
            return $inner;
        }

        return "\${$this->name()} = null;\nif ({$accessor} !== null) {\n" . $this->indentCode($inner, 1) . "\n}";
    }

    public function convertTypeToJSON(string $outputVarName = 'output'): string
    {
        $keyStr = var_export($this->key, true);
        $map    = $this->generateOutputMappingExpr("\$this->{$this->name()}");

        return "\${$outputVarName}[{$keyStr}] = {$map};";
    }

    public function generateSubTypes(SchemaToClass $generator): void
    {
        $this->inner->generateSubTypes($generator);
    }

    public function typeAnnotation(): string
    {
        $inner = $this->inner->typeAnnotation();
        if ($inner === "mixed" || Nullability::typeContainsNull($inner)) {
            return $inner;
        }

        return "{$inner}|null";
    }

    public function typeHint(string $phpVersion): ?string
    {
        $inner = $this->inner->typeHint($phpVersion);

        if ($inner === null) {
            // A typed property is required to tell an unset property from one
            // that is explicitly null (see OptionalPropertyDecorator).
            return Semver::satisfies($phpVersion, ">=8.0") ? "mixed" : null;
        }

        if ($inner === "mixed" || $inner === "null" || str_starts_with($inner, "?") || Nullability::typeContainsNull($inner)) {
            return $inner;
        }

        if (str_contains($inner, "|")) {
            return "{$inner}|null";
        }

        if (Semver::satisfies($phpVersion, "<7.1")) {
            return null;
        }

        return "?{$inner}";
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
        $inner = $this->inner->generateInputMappingExpr($expr, $asserted);
        if ($inner === $expr) {
            return $expr;
        }

        return "({$expr} !== null) ? ({$inner}) : null";
    }

    public function generateOutputMappingExpr(string $expr): string
    {
        $inner = $this->inner->generateOutputMappingExpr($expr);
        if ($inner === $expr) {
            return $expr;
        }

        return "({$expr} !== null) ? ({$inner}) : null";
    }

    public function generateCloneExpr(string $expr): string
    {
        $inner = $this->inner->generateCloneExpr($expr);
        if ($inner === $expr) {
            return $expr;
        }

        return "({$expr} !== null) ? ({$inner}) : null";
    }

    public function cloneProperty(): ?string
    {
        $inner = $this->inner->cloneProperty();
        if ($inner === null) {
            return null;
        }

        return "if (isset(\$this->{$this->name()})) {\n" . $this->indentCode($inner, 1) . "\n}";
    }

    public function formatValue(mixed $value): PropertyValueGenerator
    {
        return $this->inner->formatValue($value);
    }

}
