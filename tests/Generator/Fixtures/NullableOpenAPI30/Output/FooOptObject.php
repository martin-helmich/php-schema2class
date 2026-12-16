<?php

declare(strict_types=1);

namespace Ns\NullableOpenAPI30;

class FooOptObject
{
    /**
     * Schema used to validate input for creating instances of this class
     *
     * @var array
     */
    private static array $internalValidationSchema = [
        'type' => 'object',
        'properties' => [
            'bar' => [
                'type' => [
                    'integer',
                    'null',
                ],
            ],
        ],
    ];

    /**
     * @var int|null
     */
    private ?int $bar;

    /**
     *
     */
    public function __construct()
    {
    }

    /**
     * @return int|null
     */
    public function getBar(): ?int
    {
        return $this->bar ?? null;
    }

    /**
     * @param int|null $bar
     * @return self
     */
    public function withBar(?int $bar): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($bar, self::$internalValidationSchema['properties']['bar']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->bar = $bar;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutBar(): self
    {
        $clone = clone $this;
        unset($clone->bar);

        return $clone;
    }

    /**
     * Builds a new instance from an input array
     *
     * @param array|object $input Input data
     * @param bool $validate Set this to false to skip validation; use at own risk
     * @return FooOptObject Created instance
     * @throws \InvalidArgumentException
     */
    public static function buildFromInput(array|object $input, bool $validate = true): FooOptObject
    {
        $input = is_array($input) ? \JsonSchema\Validator::arrayToObjectRecursive($input) : $input;
        if ($validate) {
            static::validateInput($input);
        }

        $bar = null;
        if (property_exists($input, 'bar')) {
            $bar = null;
            if ($input->{'bar'} !== null) {
                $bar = (int)($input->{'bar'});
            }
        }

        $obj = new self();
        if (property_exists($input, 'bar')) {
            $obj->bar = $bar;
        }
        return $obj;
    }

    /**
     * Converts this object back to a simple array that can be JSON-serialized
     *
     * @return array Converted array
     */
    public function toJson(): array
    {
        $output = [];
        if (array_key_exists('bar', get_object_vars($this))) {
            $output['bar'] = $this->bar;
        }

        return $output;
    }

    /**
     * Validates an input array
     *
     * @param array|object $input Input data
     * @param bool $return Return instead of throwing errors
     * @return bool Validation result
     * @throws \InvalidArgumentException
     */
    public static function validateInput(array|object $input, bool $return = false): bool
    {
        $validator = new \JsonSchema\Validator();
        $input = is_array($input) ? \JsonSchema\Validator::arrayToObjectRecursive($input) : $input;
        $validator->validate($input, self::$internalValidationSchema);

        if (!$validator->isValid() && !$return) {
            $errors = array_map(function(array $e): string {
                return $e["property"] . ": " . $e["message"];
            }, $validator->getErrors());
            throw new \InvalidArgumentException(join(", ", $errors));
        }

        return $validator->isValid();
    }

    public function __clone()
    {
    }
}