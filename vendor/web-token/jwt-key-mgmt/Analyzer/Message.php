<?php

declare(strict_types=1);



namespace Jose\Component\KeyManagement\Analyzer;

use JsonSerializable;

class Message implements JsonSerializable
{
    public const SEVERITY_LOW = 'low';

    public const SEVERITY_MEDIUM = 'medium';

    public const SEVERITY_HIGH = 'high';
    
    private $message;

    
    private $severity;

    
    private function __construct(string $message, string $severity)
    {
        $this->message = $message;
        $this->severity = $severity;
    }

    
    public static function low(string $message): self
    {
        return new self($message, self::SEVERITY_LOW);
    }

    
    public static function medium(string $message): self
    {
        return new self($message, self::SEVERITY_MEDIUM);
    }

    
    public static function high(string $message): self
    {
        return new self($message, self::SEVERITY_HIGH);
    }

    
    public function getMessage(): string
    {
        return $this->message;
    }

    
    public function getSeverity(): string
    {
        return $this->severity;
    }

    public function jsonSerialize(): array
    {
        return [
            'message' => $this->message,
            'severity' => $this->severity,
        ];
    }
}
