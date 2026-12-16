<?php
declare(strict_types=1);

namespace Helmich\Schema2Class\Generator;

/**
 * Helpers for the different ways a JSON schema (or an OpenAPI schema object)
 * can declare that `null` is an allowed value:
 *
 * - `nullable: true` (OpenAPI 3.0)
 * - `type: [X, "null"]` (JSON Schema, OpenAPI 3.1+)
 * - a `{type: "null"}` alternative in a `oneOf` or `anyOf`
 * - `null` among the `enum` values
 */
final class Nullability
{
    /**
     * Keywords that do not constrain a value; they stay on the outer schema
     * when a nullable schema is wrapped into an `anyOf` (see toValidationSchema).
     */
    private const array ANNOTATION_KEYWORDS = [
        "title",
        "description",
        "default",
        "example",
        "examples",
        "deprecated",
        "readOnly",
        "writeOnly",
        "\$comment",
        "externalDocs",
    ];

    /**
     * Keywords that a `type` list cannot make nullable, because they would
     * still reject `null`.
     */
    private const array COMPOSITION_KEYWORDS = ["\$ref", "allOf", "oneOf", "anyOf", "not", "const"];

    /** Keywords containing a single sub-schema. */
    private const array SCHEMA_KEYWORDS = [
        "items",
        "additionalItems",
        "additionalProperties",
        "not",
        "contains",
        "propertyNames",
        "if",
        "then",
        "else",
        "unevaluatedItems",
        "unevaluatedProperties",
    ];

    /** Keywords containing a list of sub-schemas. */
    private const array SCHEMA_LIST_KEYWORDS = ["allOf", "anyOf", "oneOf", "prefixItems", "items"];

    /** Keywords containing a map of sub-schemas. */
    private const array SCHEMA_MAP_KEYWORDS = ["properties", "patternProperties", "definitions", "\$defs", "dependentSchemas"];

    /**
     * Tests if a schema explicitly allows `null` (in addition to other values).
     * Schemas that allow nothing but `null` are not considered nullable.
     */
    public static function isNullable(array $schema): bool
    {
        if (self::isNullSchema($schema)) {
            return false;
        }

        if (($schema["nullable"] ?? false) === true) {
            return true;
        }

        if (isset($schema["type"]) && is_array($schema["type"]) && in_array("null", $schema["type"], true)) {
            return true;
        }

        if (isset($schema["enum"]) && is_array($schema["enum"]) && in_array(null, $schema["enum"], true)) {
            return true;
        }

        foreach (["oneOf", "anyOf"] as $keyword) {
            if (!isset($schema[$keyword]) || !is_array($schema[$keyword])) {
                continue;
            }

            foreach ($schema[$keyword] as $alternative) {
                if (is_array($alternative) && (self::isNullSchema($alternative) || self::isNullable($alternative))) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Tests if a schema allows nothing but `null`, like `{type: "null"}`.
     */
    public static function isNullSchema(array $schema): bool
    {
        if (isset($schema["type"]) && ($schema["type"] === "null" || $schema["type"] === ["null"])) {
            return true;
        }

        return isset($schema["enum"]) && $schema["enum"] === [null];
    }

    /**
     * Returns the schema describing the non-null values of a nullable schema,
     * with all markers of nullability removed. A `oneOf`/`anyOf` that is left
     * with a single alternative is replaced by that alternative. Schemas that
     * are not nullable are returned unchanged.
     */
    public static function withoutNull(array $schema): array
    {
        if (!self::isNullable($schema)) {
            return $schema;
        }

        if (($schema["nullable"] ?? false) === true) {
            unset($schema["nullable"]);
        }

        if (isset($schema["type"]) && is_array($schema["type"])) {
            $types          = array_values(array_filter($schema["type"], fn($t) => $t !== "null"));
            $schema["type"] = count($types) === 1 ? $types[0] : $types;
        }

        if (isset($schema["enum"]) && is_array($schema["enum"])) {
            $schema["enum"] = array_values(array_filter($schema["enum"], fn($v) => $v !== null));
        }

        foreach (["oneOf", "anyOf"] as $keyword) {
            if (!isset($schema[$keyword]) || !is_array($schema[$keyword])) {
                continue;
            }

            $alternatives = [];
            foreach ($schema[$keyword] as $alternative) {
                if (is_array($alternative) && self::isNullSchema($alternative)) {
                    continue;
                }

                $alternatives[] = is_array($alternative) ? self::withoutNull($alternative) : $alternative;
            }

            if (count($alternatives) === 1 && is_array($alternatives[0])) {
                unset($schema[$keyword]);
                $schema = array_merge($schema, $alternatives[0]);
                continue;
            }

            $schema[$keyword] = $alternatives;
        }

        return $schema;
    }

    /**
     * Translates `nullable: true` (which JSON schema validators do not know)
     * anywhere within a schema into an equivalent form that validators
     * understand: `type: X` becomes `type: [X, "null"]` (and `null` is added
     * to an `enum`); schemas for which a type list would not be enough (like
     * `$ref`, `allOf` or `oneOf`) are wrapped into an `anyOf` with a
     * `{type: "null"}` alternative.
     *
     * Schemas that do not contain `nullable: true` are returned unchanged.
     */
    public static function toValidationSchema(array $schema): array
    {
        foreach (self::SCHEMA_KEYWORDS as $keyword) {
            if (isset($schema[$keyword]) && is_array($schema[$keyword]) && !array_is_list($schema[$keyword])) {
                $schema[$keyword] = self::toValidationSchema($schema[$keyword]);
            }
        }

        foreach (self::SCHEMA_LIST_KEYWORDS as $keyword) {
            if (isset($schema[$keyword]) && is_array($schema[$keyword]) && array_is_list($schema[$keyword])) {
                $schema[$keyword] = array_map(
                    fn($s) => is_array($s) ? self::toValidationSchema($s) : $s,
                    $schema[$keyword],
                );
            }
        }

        foreach (self::SCHEMA_MAP_KEYWORDS as $keyword) {
            if (isset($schema[$keyword]) && is_array($schema[$keyword])) {
                $schema[$keyword] = array_map(
                    fn($s) => is_array($s) ? self::toValidationSchema($s) : $s,
                    $schema[$keyword],
                );
            }
        }

        if (($schema["nullable"] ?? false) !== true) {
            return $schema;
        }

        unset($schema["nullable"]);

        foreach (self::COMPOSITION_KEYWORDS as $keyword) {
            if (array_key_exists($keyword, $schema)) {
                return self::wrapIntoNullableAnyOf($schema);
            }
        }

        if (isset($schema["type"]) && is_string($schema["type"])) {
            $schema["type"] = [$schema["type"], "null"];
        } else if (isset($schema["type"]) && is_array($schema["type"]) && !in_array("null", $schema["type"], true)) {
            $schema["type"][] = "null";
        }

        if (isset($schema["enum"]) && is_array($schema["enum"]) && !in_array(null, $schema["enum"], true)) {
            $schema["enum"][] = null;
        }

        return $schema;
    }

    private static function wrapIntoNullableAnyOf(array $schema): array
    {
        $outer = [];
        $inner = [];

        foreach ($schema as $keyword => $value) {
            if (in_array($keyword, self::ANNOTATION_KEYWORDS, true)) {
                $outer[$keyword] = $value;
            } else {
                $inner[$keyword] = $value;
            }
        }

        $outer["anyOf"] = [$inner, ["type" => "null"]];
        return $outer;
    }

    /**
     * Tests if a type annotation or type hint (like `int|null`) contains `null`.
     */
    public static function typeContainsNull(string $type): bool
    {
        return preg_match('/(^|\|)null($|\|)/', $type) === 1;
    }

    /**
     * Builds an expression testing if the input contains a key, even if its value is null
     * (as opposed to `isset()`, which is false for null values).
     */
    public static function keyExistsExpr(string $key, string $inputVarName, bool $object): string
    {
        $keyStr = var_export($key, true);
        return $object ? "property_exists(\${$inputVarName}, {$keyStr})" : "array_key_exists({$keyStr}, \${$inputVarName})";
    }
}
