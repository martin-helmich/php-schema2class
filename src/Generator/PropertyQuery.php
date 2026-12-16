<?php
namespace Helmich\Schema2Class\Generator;

use Helmich\Schema2Class\Generator\Property\DefaultPropertyDecorator;
use Helmich\Schema2Class\Generator\Property\NullablePropertyDecorator;
use Helmich\Schema2Class\Generator\Property\OptionalPropertyDecorator;
use Helmich\Schema2Class\Generator\Property\PropertyInterface;

class PropertyQuery
{
    /**
     * Tests if a property accepts null as an explicit value (as opposed to
     * optional properties, which may also be null when not set).
     */
    public static function isNullable(PropertyInterface $property): bool
    {
        while ($property instanceof OptionalPropertyDecorator || $property instanceof DefaultPropertyDecorator) {
            $property = $property->unwrap();
        }

        return $property instanceof NullablePropertyDecorator;
    }

    public static function isDeprecated(PropertyInterface $property): bool
    {
        $schema = $property->schema();
        if (isset($schema["deprecated"]) && $schema["deprecated"]) {
            return true;
        }

        if (isset($schema["allOf"])) {
            foreach ($schema["allOf"] as $subSchema) {
                if (isset($subSchema["deprecated"]) && $subSchema["deprecated"]) {
                    return true;
                }
            }
        }

        return false;
    }
}