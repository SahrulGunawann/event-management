<?php

declare(strict_types=1);



namespace Jose\Component\Signature\Serializer;

use InvalidArgumentException;
use Jose\Component\Signature\JWS;

class JWSSerializerManager
{
    
    private $serializers = [];

    
    public function __construct(array $serializers)
    {
        foreach ($serializers as $serializer) {
            $this->add($serializer);
        }
    }

    
    public function list(): array
    {
        return array_keys($this->serializers);
    }

    
    public function serialize(string $name, JWS $jws, ?int $signatureIndex = null): string
    {
        if (!isset($this->serializers[$name])) {
            throw new InvalidArgumentException(sprintf('Unsupported serializer "%s".', $name));
        }

        return $this->serializers[$name]->serialize($jws, $signatureIndex);
    }

    
    public function unserialize(string $input, ?string &$name = null): JWS
    {
        foreach ($this->serializers as $serializer) {
            try {
                $jws = $serializer->unserialize($input);
                $name = $serializer->name();

                return $jws;
            } catch (InvalidArgumentException $e) {
                continue;
            }
        }

        throw new InvalidArgumentException('Unsupported input.');
    }

    private function add(JWSSerializer $serializer): void
    {
        $this->serializers[$serializer->name()] = $serializer;
    }
}
