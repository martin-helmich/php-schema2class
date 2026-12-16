<?php
declare(strict_types = 1);

namespace Helmich\Schema2Class\Generator;

use Helmich\Schema2Class\Generator\Property\BooleanProperty;
use Helmich\Schema2Class\Generator\Property\DefaultPropertyDecorator;
use Helmich\Schema2Class\Generator\Property\NumberProperty;
use Helmich\Schema2Class\Generator\Property\ObjectArrayProperty;
use Helmich\Schema2Class\Generator\Property\PrimitiveArrayProperty;
use Helmich\Schema2Class\Generator\Property\DateProperty;
use Helmich\Schema2Class\Generator\Property\IntegerProperty;
use Helmich\Schema2Class\Generator\Property\IntersectProperty;
use Helmich\Schema2Class\Generator\Property\MixedProperty;
use Helmich\Schema2Class\Generator\Property\NestedObjectProperty;
use Helmich\Schema2Class\Generator\Property\NullablePropertyDecorator;
use Helmich\Schema2Class\Generator\Property\OptionalPropertyDecorator;
use Helmich\Schema2Class\Generator\Property\PropertyInterface;
use Helmich\Schema2Class\Generator\Property\ReferenceArrayProperty;
use Helmich\Schema2Class\Generator\Property\ReferenceMapProperty;
use Helmich\Schema2Class\Generator\Property\ReferenceProperty;
use Helmich\Schema2Class\Generator\Property\StringEnumProperty;
use Helmich\Schema2Class\Generator\Property\StringProperty;
use Helmich\Schema2Class\Generator\Property\UnionProperty;

class PropertyBuilder
{
    /** @var class-string[] */
    private static array $propertyTypes = [
        IntersectProperty::class,
        UnionProperty::class,
        DateProperty::class,
        StringEnumProperty::class,
        StringProperty::class,
        IntegerProperty::class,
        NumberProperty::class,
        NestedObjectProperty::class,
        ObjectArrayProperty::class,
        ReferenceArrayProperty::class,
        ReferenceMapProperty::class,
        PrimitiveArrayProperty::class,
        BooleanProperty::class,
        ReferenceProperty::class,
        MixedProperty::class,
    ];

    /**
     * @param GeneratorRequest $req
     * @param string           $name
     * @param array            $definition
     * @param bool             $isRequired
     * @return PropertyInterface
     * @throws GeneratorException
     */
    public static function buildPropertyFromSchema(GeneratorRequest $req, string $name, array $definition, bool $isRequired): PropertyInterface
    {
        // The property types only handle the non-null values; nullability is
        // added on top by the NullablePropertyDecorator.
        $isNullable = Nullability::isNullable($definition);
        if ($isNullable) {
            $definition = Nullability::withoutNull($definition);
        }

        $definition = self::collapseSingleAlternativeUnion($definition);

        foreach (self::$propertyTypes as $propertyType) {
            if ($propertyType::canHandleSchema($definition)) {
                /** @var PropertyInterface $property */
                $property = new $propertyType($name, $definition, $req);

                return self::decorateProperty($req, $name, $property, $definition, $isRequired, $isNullable);
            }
        }

        /** @psalm-suppress PossiblyFalseOperand */
        throw new GeneratorException("cannot map type " . json_encode($definition));
    }

    /**
     * Applies the decorators for nullable, optional and default-valued properties.
     *
     * The order matters: the nullable decorator (which handles the value) must be
     * inside the default and optional decorators (which handle whether the value is
     * present at all), because these generate the guards that read and write the
     * value, and the null handling must happen inside those guards. Decorators do
     * not rely on this order themselves; they only use PropertyInterface::isNullable().
     */
    private static function decorateProperty(GeneratorRequest $req, string $name, PropertyInterface $property, array $definition, bool $isRequired, bool $isNullable): PropertyInterface
    {
        $hasDefault = isset($definition["default"]);

        if ($hasDefault && $req->getOptions()->getTreatValuesWithDefaultAsOptional()) {
            if ($isNullable) {
                $property = new NullablePropertyDecorator($name, $property);
            }

            return new DefaultPropertyDecorator($name, $property);
        }

        if ($isRequired) {
            return $isNullable ? new NullablePropertyDecorator($name, $property) : $property;
        }

        $distinguishNullFromUnset = false;

        if ($isNullable) {
            $nullableProperty = new NullablePropertyDecorator($name, $property);

            // Telling an explicit null apart from an absent value requires typed
            // properties, which can be left uninitialized.
            $distinguishNullFromUnset = !$hasDefault
                && $req->isAtLeastPHP("7.4")
                && $nullableProperty->typeHint($req->getTargetPHPVersion()) !== null;

            // Otherwise, null means "not set", like for any other optional property.
            if ($distinguishNullFromUnset || $hasDefault) {
                $property = $nullableProperty;
            }
        }

        return new OptionalPropertyDecorator($name, $property, $distinguishNullFromUnset);
    }

    /**
     * A oneOf/anyOf with a single alternative is that alternative; building a
     * union for it would only generate a match() with a single arm.
     *
     * @param array $definition
     * @return array
     */
    private static function collapseSingleAlternativeUnion(array $definition): array
    {
        foreach (["oneOf", "anyOf"] as $keyword) {
            if (!isset($definition[$keyword]) || !is_array($definition[$keyword]) || count($definition[$keyword]) !== 1) {
                continue;
            }

            $alternative = reset($definition[$keyword]);
            if (!is_array($alternative)) {
                continue;
            }

            unset($definition[$keyword]);
            return array_merge($definition, $alternative);
        }

        return $definition;
    }
}