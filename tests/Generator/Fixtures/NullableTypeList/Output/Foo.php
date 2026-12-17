<?php

declare(strict_types=1);

namespace Ns\NullableTypeList;

class Foo
{
    /**
     * Schema used to validate input for creating instances of this class
     *
     * @var array
     */
    private static array $internalValidationSchema = [
        'required' => [
            'reqString',
            'reqEnum',
        ],
        'properties' => [
            'reqString' => [
                'type' => [
                    'string',
                    'null',
                ],
            ],
            'optString' => [
                'type' => [
                    'string',
                    'null',
                ],
                'maxLength' => 16,
            ],
            'optInt' => [
                'type' => [
                    'integer',
                    'null',
                ],
            ],
            'optNumber' => [
                'type' => [
                    'number',
                    'null',
                ],
            ],
            'optBool' => [
                'type' => [
                    'boolean',
                    'null',
                ],
            ],
            'reqEnum' => [
                'type' => [
                    'string',
                    'null',
                ],
                'enum' => [
                    'a',
                    'b',
                    null,
                ],
            ],
            'optObject' => [
                'type' => [
                    'object',
                    'null',
                ],
                'properties' => [
                    'bar' => [
                        'type' => [
                            'integer',
                            'null',
                        ],
                    ],
                ],
            ],
            'optAllOfRef' => [
                'description' => 'Set to `null` to remove; omit it to keep unchanged.',
                'anyOf' => [
                    [
                        'allOf' => [
                            [
                                '$ref' => '#/properties/address',
                            ],
                        ],
                    ],
                    [
                        'type' => 'null',
                    ],
                ],
            ],
            'optRef' => [
                'anyOf' => [
                    [
                        '$ref' => '#/properties/address',
                    ],
                    [
                        'type' => 'null',
                    ],
                ],
            ],
            'optUnion' => [
                'anyOf' => [
                    [
                        'oneOf' => [
                            [
                                'type' => 'integer',
                            ],
                            [
                                'type' => 'string',
                                'enum' => [
                                    'auto',
                                ],
                            ],
                        ],
                    ],
                    [
                        'type' => 'null',
                    ],
                ],
            ],
            'optFlatUnion' => [
                'oneOf' => [
                    [
                        'type' => 'null',
                    ],
                    [
                        'type' => 'integer',
                    ],
                    [
                        'type' => 'string',
                    ],
                ],
            ],
            'optArray' => [
                'type' => [
                    'array',
                    'null',
                ],
                'items' => [
                    'type' => 'string',
                ],
            ],
            'optArrayOfNullables' => [
                'type' => 'array',
                'items' => [
                    'type' => [
                        'string',
                        'null',
                    ],
                ],
            ],
            'optMapOfNullables' => [
                'type' => 'object',
                'additionalProperties' => [
                    'type' => [
                        'integer',
                        'null',
                    ],
                ],
            ],
            'address' => [
                'type' => 'object',
                'required' => [
                    'city',
                    'street',
                ],
                'properties' => [
                    'city' => [
                        'type' => 'string',
                        'maxLength' => 32,
                    ],
                    'street' => [
                        'type' => 'string',
                    ],
                ],
            ],
        ],
    ];

    /**
     * @var string|null
     */
    private ?string $reqString;

    /**
     * @var string|null
     */
    private ?string $optString;

    /**
     * @var int|null
     */
    private ?int $optInt;

    /**
     * @var int|float|null
     */
    private int|float|null $optNumber;

    /**
     * @var bool|null
     */
    private ?bool $optBool;

    /**
     * @var FooReqEnum|null
     */
    private ?FooReqEnum $reqEnum;

    /**
     * @var FooOptObject|null
     */
    private ?FooOptObject $optObject;

    /**
     * Set to `null` to remove; omit it to keep unchanged.
     *
     * @var FooOptAllOfRef|null
     */
    private ?FooOptAllOfRef $optAllOfRef;

    /**
     * @var \Helmich\Schema2Class\Example\CustomerAddress|null
     */
    private ?\Helmich\Schema2Class\Example\CustomerAddress $optRef;

    /**
     * @var int|FooOptUnionAlternative2|null
     */
    private FooOptUnionAlternative2|int|null $optUnion;

    /**
     * @var int|string|null
     */
    private int|string|null $optFlatUnion;

    /**
     * @var string[]|null
     */
    private ?array $optArray;

    /**
     * @var (string|null)[]
     */
    private ?array $optArrayOfNullables = null;

    /**
     * @var (int|null)[]
     */
    private ?array $optMapOfNullables = null;

    /**
     * @var FooAddress|null
     */
    private ?FooAddress $address = null;

    /**
     * @param string|null $reqString
     * @param FooReqEnum|null $reqEnum
     */
    public function __construct(?string $reqString, ?FooReqEnum $reqEnum)
    {
        $this->reqString = $reqString;
        $this->reqEnum = $reqEnum;
    }

    /**
     * @return string|null
     */
    public function getReqString(): ?string
    {
        return $this->reqString ?? null;
    }

    /**
     * @return string|null
     */
    public function getOptString(): ?string
    {
        return $this->optString ?? null;
    }

    /**
     * @return int|null
     */
    public function getOptInt(): ?int
    {
        return $this->optInt ?? null;
    }

    /**
     * @return int|float|null
     */
    public function getOptNumber(): int|float|null
    {
        return $this->optNumber ?? null;
    }

    /**
     * @return bool|null
     */
    public function getOptBool(): ?bool
    {
        return $this->optBool ?? null;
    }

    /**
     * @return FooReqEnum|null
     */
    public function getReqEnum(): ?FooReqEnum
    {
        return $this->reqEnum ?? null;
    }

    /**
     * @return FooOptObject|null
     */
    public function getOptObject(): ?FooOptObject
    {
        return $this->optObject ?? null;
    }

    /**
     * @return FooOptAllOfRef|null
     */
    public function getOptAllOfRef(): ?FooOptAllOfRef
    {
        return $this->optAllOfRef ?? null;
    }

    /**
     * @return \Helmich\Schema2Class\Example\CustomerAddress|null
     */
    public function getOptRef(): ?\Helmich\Schema2Class\Example\CustomerAddress
    {
        return $this->optRef ?? null;
    }

    /**
     * @return int|FooOptUnionAlternative2|null
     */
    public function getOptUnion(): FooOptUnionAlternative2|int|null
    {
        return $this->optUnion ?? null;
    }

    /**
     * @return int|string|null
     */
    public function getOptFlatUnion(): int|string|null
    {
        return $this->optFlatUnion ?? null;
    }

    /**
     * @return string[]|null
     */
    public function getOptArray(): ?array
    {
        return $this->optArray ?? null;
    }

    /**
     * @return (string|null)[]
     */
    public function getOptArrayOfNullables(): ?array
    {
        return $this->optArrayOfNullables ?? null;
    }

    /**
     * @return (int|null)[]
     */
    public function getOptMapOfNullables(): ?array
    {
        return $this->optMapOfNullables ?? null;
    }

    /**
     * @return FooAddress|null
     */
    public function getAddress(): ?FooAddress
    {
        return $this->address ?? null;
    }

    /**
     * @param string|null $reqString
     * @return self
     */
    public function withReqString(?string $reqString): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($reqString, self::$internalValidationSchema['properties']['reqString']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->reqString = $reqString;

        return $clone;
    }

    /**
     * @param string|null $optString
     * @return self
     */
    public function withOptString(?string $optString): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optString, self::$internalValidationSchema['properties']['optString']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->optString = $optString;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptString(): self
    {
        $clone = clone $this;
        unset($clone->optString);

        return $clone;
    }

    /**
     * @param int|null $optInt
     * @return self
     */
    public function withOptInt(?int $optInt): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optInt, self::$internalValidationSchema['properties']['optInt']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->optInt = $optInt;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptInt(): self
    {
        $clone = clone $this;
        unset($clone->optInt);

        return $clone;
    }

    /**
     * @param int|float|null $optNumber
     * @return self
     */
    public function withOptNumber(int|float|null $optNumber): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optNumber, self::$internalValidationSchema['properties']['optNumber']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->optNumber = $optNumber;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptNumber(): self
    {
        $clone = clone $this;
        unset($clone->optNumber);

        return $clone;
    }

    /**
     * @param bool|null $optBool
     * @return self
     */
    public function withOptBool(?bool $optBool): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optBool, self::$internalValidationSchema['properties']['optBool']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->optBool = $optBool;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptBool(): self
    {
        $clone = clone $this;
        unset($clone->optBool);

        return $clone;
    }

    /**
     * @param FooReqEnum|null $reqEnum
     * @return self
     */
    public function withReqEnum(?FooReqEnum $reqEnum): self
    {
        $clone = clone $this;
        $clone->reqEnum = $reqEnum;

        return $clone;
    }

    /**
     * @param FooOptObject|null $optObject
     * @return self
     */
    public function withOptObject(?FooOptObject $optObject): self
    {
        $clone = clone $this;
        $clone->optObject = $optObject;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptObject(): self
    {
        $clone = clone $this;
        unset($clone->optObject);

        return $clone;
    }

    /**
     * @param FooOptAllOfRef|null $optAllOfRef
     * @return self
     */
    public function withOptAllOfRef(?FooOptAllOfRef $optAllOfRef): self
    {
        $clone = clone $this;
        $clone->optAllOfRef = $optAllOfRef;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptAllOfRef(): self
    {
        $clone = clone $this;
        unset($clone->optAllOfRef);

        return $clone;
    }

    /**
     * @param \Helmich\Schema2Class\Example\CustomerAddress|null $optRef
     * @return self
     */
    public function withOptRef(?\Helmich\Schema2Class\Example\CustomerAddress $optRef): self
    {
        $clone = clone $this;
        $clone->optRef = $optRef;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptRef(): self
    {
        $clone = clone $this;
        unset($clone->optRef);

        return $clone;
    }

    /**
     * @param int|FooOptUnionAlternative2|null $optUnion
     * @return self
     */
    public function withOptUnion(FooOptUnionAlternative2|int|null $optUnion): self
    {
        $clone = clone $this;
        $clone->optUnion = $optUnion;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptUnion(): self
    {
        $clone = clone $this;
        unset($clone->optUnion);

        return $clone;
    }

    /**
     * @param int|string|null $optFlatUnion
     * @return self
     */
    public function withOptFlatUnion(int|string|null $optFlatUnion): self
    {
        $clone = clone $this;
        $clone->optFlatUnion = $optFlatUnion;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptFlatUnion(): self
    {
        $clone = clone $this;
        unset($clone->optFlatUnion);

        return $clone;
    }

    /**
     * @param string[]|null $optArray
     * @return self
     */
    public function withOptArray(?array $optArray): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optArray, self::$internalValidationSchema['properties']['optArray']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->optArray = $optArray;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptArray(): self
    {
        $clone = clone $this;
        unset($clone->optArray);

        return $clone;
    }

    /**
     * @param (string)[] $optArrayOfNullables
     * @return self
     */
    public function withOptArrayOfNullables(array $optArrayOfNullables): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optArrayOfNullables, self::$internalValidationSchema['properties']['optArrayOfNullables']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->optArrayOfNullables = $optArrayOfNullables;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptArrayOfNullables(): self
    {
        $clone = clone $this;
        unset($clone->optArrayOfNullables);

        return $clone;
    }

    /**
     * @param (int)[] $optMapOfNullables
     * @return self
     */
    public function withOptMapOfNullables(array $optMapOfNullables): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($optMapOfNullables, self::$internalValidationSchema['properties']['optMapOfNullables']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->optMapOfNullables = $optMapOfNullables;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptMapOfNullables(): self
    {
        $clone = clone $this;
        unset($clone->optMapOfNullables);

        return $clone;
    }

    /**
     * @param FooAddress $address
     * @return self
     */
    public function withAddress(FooAddress $address): self
    {
        $clone = clone $this;
        $clone->address = $address;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutAddress(): self
    {
        $clone = clone $this;
        unset($clone->address);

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

        $reqString = $input->{'reqString'};
        $optString = null;
        if (property_exists($input, 'optString')) {
            $optString = $input->{'optString'};
        }
        $optInt = null;
        if (property_exists($input, 'optInt')) {
            $optInt = null;
            if ($input->{'optInt'} !== null) {
                $optInt = (int)($input->{'optInt'});
            }
        }
        $optNumber = null;
        if (property_exists($input, 'optNumber')) {
            $optNumber = null;
            if ($input->{'optNumber'} !== null) {
                $optNumber = str_contains((string)($input->{'optNumber'}), '.') ? (float)($input->{'optNumber'}) : (int)($input->{'optNumber'});
            }
        }
        $optBool = null;
        if (property_exists($input, 'optBool')) {
            $optBool = null;
            if ($input->{'optBool'} !== null) {
                $optBool = (bool)($input->{'optBool'});
            }
        }
        $reqEnum = null;
        if ($input->{'reqEnum'} !== null) {
            $reqEnum = FooReqEnum::from($input->{'reqEnum'});
        }
        $optObject = null;
        if (property_exists($input, 'optObject')) {
            $optObject = null;
            if ($input->{'optObject'} !== null) {
                $optObject = FooOptObject::buildFromInput($input->{'optObject'}, validate: $validate);
            }
        }
        $optAllOfRef = null;
        if (property_exists($input, 'optAllOfRef')) {
            $optAllOfRef = null;
            if ($input->{'optAllOfRef'} !== null) {
                $optAllOfRef = FooOptAllOfRef::buildFromInput($input->{'optAllOfRef'}, validate: $validate);
            }
        }
        $optRef = null;
        if (property_exists($input, 'optRef')) {
            $optRef = null;
            if ($input->{'optRef'} !== null) {
                $optRef = \Helmich\Schema2Class\Example\CustomerAddress::buildFromInput($input->{'optRef'}, validate: $validate);
            }
        }
        $optUnion = null;
        if (property_exists($input, 'optUnion')) {
            $optUnion = null;
            if ($input->{'optUnion'} !== null) {
                $optUnion = match (true) {
                    is_int($input->{'optUnion'}) => $input->{'optUnion'},
                    FooOptUnionAlternative2::tryFrom($input->{'optUnion'}) !== null => FooOptUnionAlternative2::from($input->{'optUnion'}),
                    default => throw new \InvalidArgumentException("could not build property 'optUnion' from JSON"),
                };
            }
        }
        $optFlatUnion = null;
        if (property_exists($input, 'optFlatUnion')) {
            $optFlatUnion = null;
            if ($input->{'optFlatUnion'} !== null) {
                $optFlatUnion = match (true) {
                    is_int($input->{'optFlatUnion'}), is_string($input->{'optFlatUnion'}) => $input->{'optFlatUnion'},
                    default => throw new \InvalidArgumentException("could not build property 'optFlatUnion' from JSON"),
                };
            }
        }
        $optArray = null;
        if (property_exists($input, 'optArray')) {
            $optArray = $input->{'optArray'};
        }
        $optArrayOfNullables = null;
        if (isset($input->{'optArrayOfNullables'})) {
            $optArrayOfNullables = $input->{'optArrayOfNullables'};
        }
        $optMapOfNullables = null;
        if (isset($input->{'optMapOfNullables'})) {
            $optMapOfNullables = (array)$input->{'optMapOfNullables'};
        }
        $address = null;
        if (isset($input->{'address'})) {
            $address = FooAddress::buildFromInput($input->{'address'}, validate: $validate);
        }

        $obj = new self($reqString, $reqEnum);
        if (property_exists($input, 'optString')) {
            $obj->optString = $optString;
        }
        if (property_exists($input, 'optInt')) {
            $obj->optInt = $optInt;
        }
        if (property_exists($input, 'optNumber')) {
            $obj->optNumber = $optNumber;
        }
        if (property_exists($input, 'optBool')) {
            $obj->optBool = $optBool;
        }
        if (property_exists($input, 'optObject')) {
            $obj->optObject = $optObject;
        }
        if (property_exists($input, 'optAllOfRef')) {
            $obj->optAllOfRef = $optAllOfRef;
        }
        if (property_exists($input, 'optRef')) {
            $obj->optRef = $optRef;
        }
        if (property_exists($input, 'optUnion')) {
            $obj->optUnion = $optUnion;
        }
        if (property_exists($input, 'optFlatUnion')) {
            $obj->optFlatUnion = $optFlatUnion;
        }
        if (property_exists($input, 'optArray')) {
            $obj->optArray = $optArray;
        }
        $obj->optArrayOfNullables = $optArrayOfNullables;
        $obj->optMapOfNullables = $optMapOfNullables;
        $obj->address = $address;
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
        $output['reqString'] = $this->reqString;
        if (array_key_exists('optString', get_object_vars($this))) {
            $output['optString'] = $this->optString;
        }
        if (array_key_exists('optInt', get_object_vars($this))) {
            $output['optInt'] = $this->optInt;
        }
        if (array_key_exists('optNumber', get_object_vars($this))) {
            $output['optNumber'] = $this->optNumber;
        }
        if (array_key_exists('optBool', get_object_vars($this))) {
            $output['optBool'] = $this->optBool;
        }
        $output['reqEnum'] = ($this->reqEnum !== null) ? (($this->reqEnum)->value) : null;
        if (array_key_exists('optObject', get_object_vars($this))) {
            $output['optObject'] = ($this->optObject !== null) ? (($this->optObject)->toJson()) : null;
        }
        if (array_key_exists('optAllOfRef', get_object_vars($this))) {
            $output['optAllOfRef'] = ($this->optAllOfRef !== null) ? (($this->optAllOfRef)->toJson()) : null;
        }
        if (array_key_exists('optRef', get_object_vars($this))) {
            $output['optRef'] = ($this->optRef !== null) ? ($this->optRef->toJson()) : null;
        }
        if (array_key_exists('optUnion', get_object_vars($this))) {
            $output['optUnion'] = ($this->optUnion !== null) ? (match (true) {
                default => null,
                is_int($this->optUnion) => $this->optUnion,
                $this->optUnion instanceof FooOptUnionAlternative2 => ($this->optUnion)->value,
            }) : null;
        }
        if (array_key_exists('optFlatUnion', get_object_vars($this))) {
            $output['optFlatUnion'] = ($this->optFlatUnion !== null) ? (match (true) {
                default => null,
                is_int($this->optFlatUnion), is_string($this->optFlatUnion) => $this->optFlatUnion,
            }) : null;
        }
        if (array_key_exists('optArray', get_object_vars($this))) {
            $output['optArray'] = $this->optArray;
        }
        if (isset($this->optArrayOfNullables)) {
            $output['optArrayOfNullables'] = $this->optArrayOfNullables;
        }
        if (isset($this->optMapOfNullables)) {
            $output['optMapOfNullables'] = $this->optMapOfNullables;
        }
        if (isset($this->address)) {
            $output['address'] = ($this->address)->toJson();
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
        if (isset($this->optObject)) {
            $this->optObject = clone $this->optObject;
        }
        if (isset($this->optAllOfRef)) {
            $this->optAllOfRef = clone $this->optAllOfRef;
        }
        if (isset($this->optUnion)) {
            $this->optUnion = match (true) {
                is_int($this->optUnion), $this->optUnion instanceof FooOptUnionAlternative2 => $this->optUnion,
            };
        }
        if (isset($this->optFlatUnion)) {
            $this->optFlatUnion = match (true) {
                is_int($this->optFlatUnion), is_string($this->optFlatUnion) => $this->optFlatUnion,
            };
        }
        if (isset($this->address)) {
            $this->address = clone $this->address;
        }
    }
}