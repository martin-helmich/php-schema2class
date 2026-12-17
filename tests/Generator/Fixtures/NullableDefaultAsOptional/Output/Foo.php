<?php

declare(strict_types=1);

namespace Ns\NullableDefaultAsOptional;

class Foo
{
    /**
     * Schema used to validate input for creating instances of this class
     *
     * @var array
     */
    private static array $internalValidationSchema = [
        'required' => [
            'reqWithDefault',
        ],
        'properties' => [
            'reqWithDefault' => [
                'type' => [
                    'integer',
                    'null',
                ],
                'default' => 10,
            ],
            'optWithDefault' => [
                'type' => [
                    'string',
                    'null',
                ],
                'default' => 'foo',
            ],
            'optWithoutDefault' => [
                'type' => [
                    'integer',
                    'null',
                ],
            ],
            'optMixed' => [
                
            ],
        ],
    ];

    /**
     * @var int|null
     */
    private ?int $reqWithDefault = 10;

    /**
     * @var string|null
     */
    private ?string $optWithDefault = 'foo';

    /**
     * @var int|null
     */
    private ?int $optWithoutDefault;

    /**
     * @var mixed|null
     */
    private mixed $optMixed;

    /**
     *
     */
    public function __construct()
    {
    }

    /**
     * @return int|null
     */
    public function getReqWithDefault(): ?int
    {
        return $this->reqWithDefault ?? null;
    }

    /**
     * @return string|null
     */
    public function getOptWithDefault(): ?string
    {
        return $this->optWithDefault ?? null;
    }

    /**
     * @return int|null
     */
    public function getOptWithoutDefault(): ?int
    {
        return $this->optWithoutDefault ?? null;
    }

    /**
     * @return mixed|null
     */
    public function getOptMixed(): mixed
    {
        return $this->optMixed ?? null;
    }

    /**
     * @param int|null $reqWithDefault
     * @return self
     */
    public function withReqWithDefault(?int $reqWithDefault): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($reqWithDefault, self::$internalValidationSchema['properties']['reqWithDefault']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        return clone($this, [
            'reqWithDefault' => $reqWithDefault,    
        ]);
        $clone->reqWithDefault = $reqWithDefault;
    }

    /**
     * @param string|null $optWithDefault
     * @return self
     */
    public function withOptWithDefault(?string $optWithDefault): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optWithDefault, self::$internalValidationSchema['properties']['optWithDefault']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        return clone($this, [
            'optWithDefault' => $optWithDefault,    
        ]);
        $clone->optWithDefault = $optWithDefault;
    }

    /**
     * @param int|null $optWithoutDefault
     * @return self
     */
    public function withOptWithoutDefault(?int $optWithoutDefault): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optWithoutDefault, self::$internalValidationSchema['properties']['optWithoutDefault']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        return clone($this, [
            'optWithoutDefault' => $optWithoutDefault,    
        ]);
        $clone->optWithoutDefault = $optWithoutDefault;
    }

    /**
     * @return self
     */
    public function withoutOptWithoutDefault(): self
    {
        $clone = clone $this;
        unset($clone->optWithoutDefault);

        return $clone;
    }

    /**
     * @param mixed $optMixed
     * @return self
     */
    public function withOptMixed(mixed $optMixed): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optMixed, self::$internalValidationSchema['properties']['optMixed']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        return clone($this, [
            'optMixed' => $optMixed,    
        ]);
        $clone->optMixed = $optMixed;
    }

    /**
     * @return self
     */
    public function withoutOptMixed(): self
    {
        $clone = clone $this;
        unset($clone->optMixed);

        return $clone;
    }

    /**
     * Builds a new instance from an input array
     *
     * @param array|object $input Input data
     * @param bool $validate Set this to false to skip validation; use at own risk
     * @return Foo Created instance
     * @throws \InvalidArgumentException
     */
    public static function buildFromInput(array|object $input, bool $validate = true): Foo
    {
        $input = is_array($input) ? \JsonSchema\Validator::arrayToObjectRecursive($input) : $input;
        if ($validate) {
            static::validateInput($input);
        }

        $reqWithDefault = 10;
        if (property_exists($input, 'reqWithDefault')) {
            $reqWithDefault = null;
            if ($input->{'reqWithDefault'} !== null) {
                $reqWithDefault = (int)($input->{'reqWithDefault'});
            }
        }
        $optWithDefault = 'foo';
        if (property_exists($input, 'optWithDefault')) {
            $optWithDefault = $input->{'optWithDefault'};
        }
        $optWithoutDefault = null;
        if (property_exists($input, 'optWithoutDefault')) {
            $optWithoutDefault = null;
            if ($input->{'optWithoutDefault'} !== null) {
                $optWithoutDefault = (int)($input->{'optWithoutDefault'});
            }
        }
        $optMixed = null;
        if (property_exists($input, 'optMixed')) {
            $optMixed = $input->{'optMixed'};
        }

        $obj = new self();
        $obj->reqWithDefault = $reqWithDefault;
        $obj->optWithDefault = $optWithDefault;
        if (property_exists($input, 'optWithoutDefault')) {
            $obj->optWithoutDefault = $optWithoutDefault;
        }
        if (property_exists($input, 'optMixed')) {
            $obj->optMixed = $optMixed;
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
        $output['reqWithDefault'] = $this->reqWithDefault;
        $output['optWithDefault'] = $this->optWithDefault;
        if (array_key_exists('optWithoutDefault', get_object_vars($this))) {
            $output['optWithoutDefault'] = $this->optWithoutDefault;
        }
        if (array_key_exists('optMixed', get_object_vars($this))) {
            $output['optMixed'] = $this->optMixed;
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