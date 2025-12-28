<?php

declare(strict_types=1);



namespace Jose\Component\KeyManagement\Analyzer;

use ArrayIterator;
use function count;
use Countable;
use IteratorAggregate;
use JsonSerializable;
use Traversable;

class MessageBag implements JsonSerializable, IteratorAggregate, Countable
{
    
    private $messages = [];

    
    public function add(Message $message): void
    {
        $this->messages[] = $message;
    }

    
    public function all(): array
    {
        return $this->messages;
    }

    
    public function jsonSerialize(): array
    {
        return array_values($this->messages);
    }

    
    public function count(): int
    {
        return count($this->messages);
    }

    
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->messages);
    }
}
