<?php
declare(strict_types=1);

namespace Helmich\Schema2Class\Generator;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NullabilityTest extends TestCase
{
    public static function nullableSchemas(): array
    {
        return [
            "nullable: true" => [
                ["type" => "string", "nullable" => true],
                ["type" => "string"],
            ],
            "type list" => [
                ["type" => ["string", "null"], "maxLength" => 3],
                ["type" => "string", "maxLength" => 3],
            ],
            "type list with multiple types" => [
                ["type" => ["string", "integer", "null"]],
                ["type" => ["string", "integer"]],
            ],
            "enum with null" => [
                ["type" => ["string", "null"], "enum" => ["a", null, "b"]],
                ["type" => "string", "enum" => ["a", "b"]],
            ],
            "anyOf with null and single alternative" => [
                ["description" => "foo", "anyOf" => [["allOf" => [['$ref' => "#/foo"]]], ["type" => "null"]]],
                ["description" => "foo", "allOf" => [['$ref' => "#/foo"]]],
            ],
            "oneOf with null and multiple alternatives" => [
                ["oneOf" => [["type" => "null"], ["type" => "integer"], ["type" => "string"]]],
                ["oneOf" => [["type" => "integer"], ["type" => "string"]]],
            ],
            "oneOf with nullable alternative" => [
                ["oneOf" => [["type" => "integer", "nullable" => true], ["type" => "string"]]],
                ["oneOf" => [["type" => "integer"], ["type" => "string"]]],
            ],
            "nullable allOf" => [
                ["allOf" => [['$ref' => "#/foo"]], "nullable" => true],
                ["allOf" => [['$ref' => "#/foo"]]],
            ],
        ];
    }

    #[DataProvider("nullableSchemas")]
    public function testNullableSchemasAreDetected(array $schema, array $withoutNull): void
    {
        $this->assertTrue(Nullability::isNullable($schema));
        $this->assertSame($withoutNull, Nullability::withoutNull($schema));
        $this->assertFalse(Nullability::isNullable($withoutNull));
    }

    public static function nonNullableSchemas(): array
    {
        return [
            "plain type" => [["type" => "string"]],
            "nullable: false" => [["type" => "string", "nullable" => false]],
            "null only" => [["type" => "null"]],
            "null-only type list" => [["type" => ["null"]]],
            "union without null" => [["oneOf" => [["type" => "string"], ["type" => "integer"]]]],
            "property named nullable" => [["type" => "object", "properties" => ["nullable" => ["type" => "boolean"]]]],
        ];
    }

    #[DataProvider("nonNullableSchemas")]
    public function testNonNullableSchemasAreLeftAlone(array $schema): void
    {
        $this->assertFalse(Nullability::isNullable($schema));
        $this->assertSame($schema, Nullability::withoutNull($schema));
        $this->assertSame($schema, Nullability::toValidationSchema($schema));
    }

    public static function validationSchemas(): array
    {
        return [
            "type" => [
                ["type" => "integer", "nullable" => true, "minimum" => 1],
                ["type" => ["integer", "null"], "minimum" => 1],
            ],
            "enum" => [
                ["type" => "string", "enum" => ["a"], "nullable" => true],
                ["type" => ["string", "null"], "enum" => ["a", null]],
            ],
            "allOf" => [
                ["allOf" => [['$ref' => "#/foo"]], "description" => "foo", "nullable" => true],
                ["description" => "foo", "anyOf" => [["allOf" => [['$ref' => "#/foo"]]], ["type" => "null"]]],
            ],
            "\$ref" => [
                ['$ref' => "#/foo", "nullable" => true],
                ["anyOf" => [['$ref' => "#/foo"], ["type" => "null"]]],
            ],
            "oneOf" => [
                ["nullable" => true, "oneOf" => [["type" => "integer"], ["type" => "string"]]],
                ["anyOf" => [["oneOf" => [["type" => "integer"], ["type" => "string"]]], ["type" => "null"]]],
            ],
            "nested" => [
                [
                    "type"       => "object",
                    "properties" => [
                        "a" => ["type" => "array", "nullable" => true, "items" => ["type" => "string", "nullable" => true]],
                        "b" => ["type" => "object", "additionalProperties" => ["type" => "integer", "nullable" => true]],
                    ],
                ],
                [
                    "type"       => "object",
                    "properties" => [
                        "a" => ["type" => ["array", "null"], "items" => ["type" => ["string", "null"]]],
                        "b" => ["type" => "object", "additionalProperties" => ["type" => ["integer", "null"]]],
                    ],
                ],
            ],
        ];
    }

    #[DataProvider("validationSchemas")]
    public function testNullableIsTranslatedForValidators(array $schema, array $expected): void
    {
        $this->assertSame($expected, Nullability::toValidationSchema($schema));
    }
}
