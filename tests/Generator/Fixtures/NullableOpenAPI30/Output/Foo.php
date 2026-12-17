<?php

declare(strict_types=1);

namespace Ns\NullableOpenAPI30;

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
            'reqObject',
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
            'optEnum' => [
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
            'reqObject' => [
                'type' => [
                    'object',
                    'null',
                ],
                'required' => [
                    'foo',
                ],
                'properties' => [
                    'foo' => [
                        'type' => 'string',
                    ],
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
            'optArray' => [
                'type' => [
                    'array',
                    'null',
                ],
                'items' => [
                    'type' => 'string',
                ],
            ],
            'optDate' => [
                'type' => [
                    'string',
                    'null',
                ],
                'format' => 'date-time',
            ],
            'optWithDefault' => [
                'type' => [
                    'string',
                    'null',
                ],
                'default' => 'foo',
            ],
            'notNullable' => [
                'type' => 'string',
                'nullable' => false,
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
     * @var FooOptEnum|null
     */
    private ?FooOptEnum $optEnum;

    /**
     * @var FooReqObject|null
     */
    private ?FooReqObject $reqObject;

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
     * @var string[]|null
     */
    private ?array $optArray;

    /**
     * @var \DateTime|null
     */
    private ?\DateTime $optDate;

    /**
     * @var string|null
     */
    private ?string $optWithDefault = 'foo';

    /**
     * @var string|null
     */
    private ?string $notNullable = null;

    /**
     * @var FooAddress|null
     */
    private ?FooAddress $address = null;

    /**
     * @param string|null $reqString
     * @param FooReqObject|null $reqObject
     */
    public function __construct(?string $reqString, ?FooReqObject $reqObject)
    {
        $this->reqString = $reqString;
        $this->reqObject = $reqObject;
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
     * @return FooOptEnum|null
     */
    public function getOptEnum(): ?FooOptEnum
    {
        return $this->optEnum ?? null;
    }

    /**
     * @return FooReqObject|null
     */
    public function getReqObject(): ?FooReqObject
    {
        return $this->reqObject ?? null;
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
     * @return string[]|null
     */
    public function getOptArray(): ?array
    {
        return $this->optArray ?? null;
    }

    /**
     * @return \DateTime|null
     */
    public function getOptDate(): ?\DateTime
    {
        return $this->optDate ?? null;
    }

    /**
     * @return string|null
     */
    public function getOptWithDefault(): ?string
    {
        return $this->optWithDefault ?? null;
    }

    /**
     * @return string|null
     */
    public function getNotNullable(): ?string
    {
        return $this->notNullable ?? null;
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
     * @param FooOptEnum|null $optEnum
     * @return self
     */
    public function withOptEnum(?FooOptEnum $optEnum): self
    {
        $clone = clone $this;
        $clone->optEnum = $optEnum;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptEnum(): self
    {
        $clone = clone $this;
        unset($clone->optEnum);

        return $clone;
    }

    /**
     * @param FooReqObject|null $reqObject
     * @return self
     */
    public function withReqObject(?FooReqObject $reqObject): self
    {
        $clone = clone $this;
        $clone->reqObject = $reqObject;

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
     * @param \DateTime|null $optDate
     * @return self
     */
    public function withOptDate(?\DateTime $optDate): self
    {
        $clone = clone $this;
        $clone->optDate = $optDate;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptDate(): self
    {
        $clone = clone $this;
        unset($clone->optDate);

        return $clone;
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

        $clone = clone $this;
        $clone->optWithDefault = $optWithDefault;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutOptWithDefault(): self
    {
        $clone = clone $this;
        $clone->optWithDefault = 'foo';

        return $clone;
    }

    /**
     * @param string $notNullable
     * @return self
     */
    public function withNotNullable(string $notNullable): self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($notNullable, self::$internalValidationSchema['properties']['notNullable']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->notNullable = $notNullable;

        return $clone;
    }

    /**
     * @return self
     */
    public function withoutNotNullable(): self
    {
        $clone = clone $this;
        unset($clone->notNullable);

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
        $optEnum = null;
        if (property_exists($input, 'optEnum')) {
            $optEnum = null;
            if ($input->{'optEnum'} !== null) {
                $optEnum = FooOptEnum::from($input->{'optEnum'});
            }
        }
        $reqObject = null;
        if ($input->{'reqObject'} !== null) {
            $reqObject = FooReqObject::buildFromInput($input->{'reqObject'}, validate: $validate);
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
        $optArray = null;
        if (property_exists($input, 'optArray')) {
            $optArray = $input->{'optArray'};
        }
        $optDate = null;
        if (property_exists($input, 'optDate')) {
            $optDate = null;
            if ($input->{'optDate'} !== null) {
                $optDate = new \DateTime($input->{'optDate'});
            }
        }
        $optWithDefault = 'foo';
        if (property_exists($input, 'optWithDefault')) {
            $optWithDefault = $input->{'optWithDefault'};
        }
        $notNullable = null;
        if (isset($input->{'notNullable'})) {
            $notNullable = $input->{'notNullable'};
        }
        $address = null;
        if (isset($input->{'address'})) {
            $address = FooAddress::buildFromInput($input->{'address'}, validate: $validate);
        }

        $obj = new self($reqString, $reqObject);
        if (property_exists($input, 'optString')) {
            $obj->optString = $optString;
        }
        if (property_exists($input, 'optInt')) {
            $obj->optInt = $optInt;
        }
        if (property_exists($input, 'optEnum')) {
            $obj->optEnum = $optEnum;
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
        if (property_exists($input, 'optArray')) {
            $obj->optArray = $optArray;
        }
        if (property_exists($input, 'optDate')) {
            $obj->optDate = $optDate;
        }
        $obj->optWithDefault = $optWithDefault;
        $obj->notNullable = $notNullable;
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
        if (array_key_exists('optEnum', get_object_vars($this))) {
            $output['optEnum'] = ($this->optEnum !== null) ? (($this->optEnum)->value) : null;
        }
        $output['reqObject'] = ($this->reqObject !== null) ? (($this->reqObject)->toJson()) : null;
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
        if (array_key_exists('optArray', get_object_vars($this))) {
            $output['optArray'] = $this->optArray;
        }
        if (array_key_exists('optDate', get_object_vars($this))) {
            $output['optDate'] = ($this->optDate !== null) ? (($this->optDate)->format(\DateTime::ATOM)) : null;
        }
        $output['optWithDefault'] = $this->optWithDefault;
        if (isset($this->notNullable)) {
            $output['notNullable'] = $this->notNullable;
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
        if (isset($this->reqObject)) {
            $this->reqObject = clone $this->reqObject;
        }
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
        if (isset($this->optDate)) {
            $this->optDate = clone $this->optDate;
        }
        if (isset($this->address)) {
            $this->address = clone $this->address;
        }
    }
}