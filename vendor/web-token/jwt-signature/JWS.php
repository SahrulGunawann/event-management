<?php

declare(strict_types=1);



namespace Jose\Component\Signature;

use function count;
use InvalidArgumentException;
use Jose\Component\Core\JWT;

class JWS implements JWT
{
    
    private $isPayloadDetached = false;

    
    private $encodedPayload;

    
    private $signatures = [];

    
    private $payload;

    public function __construct(?string $payload, ?string $encodedPayload = null, bool $isPayloadDetached = false)
    {
        $this->payload = $payload;
        $this->encodedPayload = $encodedPayload;
        $this->isPayloadDetached = $isPayloadDetached;
    }

    public function getPayload(): ?string
    {
        return $this->payload;
    }

    
    public function isPayloadDetached(): bool
    {
        return $this->isPayloadDetached;
    }

    
    public function getEncodedPayload(): ?string
    {
        if (true === $this->isPayloadDetached()) {
            return null;
        }

        return $this->encodedPayload;
    }

    
    public function getSignatures(): array
    {
        return $this->signatures;
    }

    
    public function getSignature(int $id): Signature
    {
        if (isset($this->signatures[$id])) {
            return $this->signatures[$id];
        }

        throw new InvalidArgumentException('The signature does not exist.');
    }

    
    public function addSignature(string $signature, array $protectedHeader, ?string $encodedProtectedHeader, array $header = []): self
    {
        $jws = clone $this;
        $jws->signatures[] = new Signature($signature, $protectedHeader, $encodedProtectedHeader, $header);

        return $jws;
    }

    
    public function countSignatures(): int
    {
        return count($this->signatures);
    }

    
    public function split(): array
    {
        $result = [];
        foreach ($this->signatures as $signature) {
            $jws = new self(
                $this->payload,
                $this->encodedPayload,
                $this->isPayloadDetached
            );
            $jws = $jws->addSignature(
                $signature->getSignature(),
                $signature->getProtectedHeader(),
                $signature->getEncodedProtectedHeader(),
                $signature->getHeader()
            );

            $result[] = $jws;
        }

        return $result;
    }
}
