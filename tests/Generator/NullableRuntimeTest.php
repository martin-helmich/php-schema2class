<?php
declare(strict_types=1);

namespace Helmich\Schema2Class\Generator;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Exercises the classes generated for the nullability snapshot fixtures
 * (see Fixtures/Nullable*), to make sure that they actually accept and
 * produce null values and tell them apart from absent values.
 */
class NullableRuntimeTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        foreach (["NullableOpenAPI30", "NullableTypeList", "NullableDefaultAsOptional"] as $fixture) {
            foreach (glob(__DIR__ . "/Fixtures/{$fixture}/Output/*.php") as $file) {
                require_once $file;
            }
        }
    }

    public static function fixtures(): array
    {
        return [
            "nullable: true" => ["Ns\\NullableOpenAPI30"],
            "type lists, anyOf" => ["Ns\\NullableTypeList"],
        ];
    }

    private static function minimalInput(string $ns): array
    {
        return $ns === "Ns\\NullableOpenAPI30"
            ? ["reqString" => null, "reqObject" => null]
            : ["reqString" => null, "reqEnum" => null];
    }

    #[DataProvider("fixtures")]
    public function testRequiredPropertiesAcceptNull(string $ns): void
    {
        $cls = "{$ns}\\Foo";
        $obj = $cls::buildFromInput(self::minimalInput($ns));

        $this->assertNull($obj->getReqString());
        $this->assertSame(self::minimalInput($ns), array_intersect_key($obj->toJson(), self::minimalInput($ns)));
    }

    #[DataProvider("fixtures")]
    public function testAbsentOptionalPropertiesAreNotSerialized(string $ns): void
    {
        $cls = "{$ns}\\Foo";
        $obj = $cls::buildFromInput(self::minimalInput($ns));

        $this->assertNull($obj->getOptString());
        $this->assertArrayNotHasKey("optString", $obj->toJson());
        $this->assertArrayNotHasKey("optAllOfRef", $obj->toJson());
    }

    public static function nullableOptionalProperties(): array
    {
        $cases = [];
        foreach (self::fixtures() as $name => [$ns]) {
            foreach (["optString", "optInt", "optObject", "optAllOfRef", "optRef", "optUnion", "optArray"] as $prop) {
                $cases["{$name}: {$prop}"] = [$ns, $prop];
            }
        }
        $cases["nullable: true: optEnum"] = ["Ns\\NullableOpenAPI30", "optEnum"];
        $cases["nullable: true: optDate"] = ["Ns\\NullableOpenAPI30", "optDate"];
        $cases["type lists, anyOf: optFlatUnion"] = ["Ns\\NullableTypeList", "optFlatUnion"];
        return $cases;
    }

    #[DataProvider("nullableOptionalProperties")]
    public function testExplicitNullIsReadAndWritten(string $ns, string $prop): void
    {
        $cls = "{$ns}\\Foo";
        $obj = $cls::buildFromInput([...self::minimalInput($ns), $prop => null]);

        $json = $obj->toJson();
        $this->assertArrayHasKey($prop, $json);
        $this->assertNull($json[$prop]);
        $this->assertNull($obj->{"get" . ucfirst($prop)}());
    }

    #[DataProvider("nullableOptionalProperties")]
    public function testExplicitNullCanBeSetAndUnset(string $ns, string $prop): void
    {
        $cls = "{$ns}\\Foo";
        $obj = $cls::buildFromInput(self::minimalInput($ns));

        $withNull = $obj->{"with" . ucfirst($prop)}(null);
        $this->assertArrayHasKey($prop, $withNull->toJson());
        $this->assertNull($withNull->toJson()[$prop]);

        $without = $withNull->{"without" . ucfirst($prop)}();
        $this->assertArrayNotHasKey($prop, $without->toJson());

        // the original instance is unchanged, and cloning works for all states
        $this->assertArrayNotHasKey($prop, $obj->toJson());
        $this->assertEquals($withNull->toJson(), (clone $withNull)->toJson());
        $this->assertEquals($without->toJson(), (clone $without)->toJson());
    }

    #[DataProvider("fixtures")]
    public function testNonNullValuesAreStillMapped(string $ns): void
    {
        $cls   = "{$ns}\\Foo";
        $input = [
            ...self::minimalInput($ns),
            "optString"   => "foo",
            "optInt"      => 42,
            "optObject"   => ["bar" => null],
            "optAllOfRef" => ["city" => "Espelkamp", "street" => "Königsberger Str. 4-6"],
            "optRef"      => ["city" => "Espelkamp", "street" => "Königsberger Str. 4-6"],
            "optUnion"    => "auto",
            "optArray"    => ["a", "b"],
        ];

        $obj = $cls::buildFromInput($input);

        $this->assertEquals($input, array_intersect_key($obj->toJson(), $input));
        $this->assertSame("auto", $cls::buildFromInput($input)->getOptUnion()->value);
        $this->assertSame(5, $cls::buildFromInput([...$input, "optUnion" => 5])->getOptUnion());
        $this->assertSame(["bar" => null], $obj->getOptObject()->toJson());
    }

    #[DataProvider("fixtures")]
    public function testValidationAcceptsNullButStillChecksTypes(string $ns): void
    {
        $cls = "{$ns}\\Foo";

        foreach (["optString", "optInt", "optObject", "optAllOfRef", "optRef", "optUnion", "optArray"] as $prop) {
            $this->assertTrue($cls::validateInput([...self::minimalInput($ns), $prop => null], true), "{$prop}: null");
        }

        $this->assertFalse($cls::validateInput([...self::minimalInput($ns), "optInt" => "foo"], true));
        $this->assertFalse($cls::validateInput([...self::minimalInput($ns), "optString" => str_repeat("x", 17)], true));
        $this->assertFalse($cls::validateInput([...self::minimalInput($ns), "optUnion" => "manual"], true));
        $this->assertFalse($cls::validateInput([...self::minimalInput($ns), "optAllOfRef" => "foo"], true));
    }

    #[DataProvider("fixtures")]
    public function testSetterValidationAcceptsNull(string $ns): void
    {
        $cls = "{$ns}\\Foo";
        $obj = $cls::buildFromInput(self::minimalInput($ns));

        $this->assertNull($obj->withOptString(null)->getOptString());
        $this->assertNull($obj->withReqString(null)->getReqString());

        $this->expectException(\InvalidArgumentException::class);
        $obj->withOptString(str_repeat("x", 17));
    }

    public function testNullableEnumValidation(): void
    {
        $this->assertTrue(\Ns\NullableOpenAPI30\Foo::validateInput(["reqString" => null, "reqObject" => null, "optEnum" => null], true));
        $this->assertFalse(\Ns\NullableOpenAPI30\Foo::validateInput(["reqString" => null, "reqObject" => null, "optEnum" => "c"], true));
        $this->assertFalse(\Ns\NullableTypeList\Foo::validateInput(["reqString" => null, "reqEnum" => "c"], true));
    }

    public function testNotNullablePropertiesKeepTheirBehaviour(): void
    {
        $this->assertFalse(\Ns\NullableOpenAPI30\Foo::validateInput(["reqString" => null, "reqObject" => null, "notNullable" => null], true));

        $obj = \Ns\NullableOpenAPI30\Foo::buildFromInput(["reqString" => null, "reqObject" => null, "notNullable" => "x"]);
        $this->assertArrayNotHasKey("notNullable", $obj->withoutNotNullable()->toJson());
    }

    public function testExplicitNullOverridesDefaultValue(): void
    {
        $withNull = \Ns\NullableDefaultAsOptional\Foo::buildFromInput(["reqWithDefault" => null, "optWithDefault" => null]);
        $this->assertNull($withNull->getReqWithDefault());
        $this->assertNull($withNull->getOptWithDefault());
        $this->assertSame(["reqWithDefault" => null, "optWithDefault" => null], $withNull->toJson());

        // reqWithDefault is required by the schema, so skip validation here
        $absent = \Ns\NullableDefaultAsOptional\Foo::buildFromInput([], validate: false);
        $this->assertSame(10, $absent->getReqWithDefault());
        $this->assertSame("foo", $absent->getOptWithDefault());
        $this->assertSame(["reqWithDefault" => 10, "optWithDefault" => "foo"], $absent->toJson());

        $nullOpenAPI30 = \Ns\NullableOpenAPI30\Foo::buildFromInput(["reqString" => null, "reqObject" => null, "optWithDefault" => null]);
        $this->assertNull($nullOpenAPI30->getOptWithDefault());
    }

    public function testNullableMixedProperty(): void
    {
        $withNull = \Ns\NullableDefaultAsOptional\Foo::buildFromInput(["reqWithDefault" => 1, "optMixed" => null]);
        $this->assertArrayHasKey("optMixed", $withNull->toJson());
        $this->assertNull($withNull->getOptMixed());

        $absent = \Ns\NullableDefaultAsOptional\Foo::buildFromInput(["reqWithDefault" => 1]);
        $this->assertArrayNotHasKey("optMixed", $absent->toJson());
        $this->assertNull($absent->getOptMixed());
    }
}
