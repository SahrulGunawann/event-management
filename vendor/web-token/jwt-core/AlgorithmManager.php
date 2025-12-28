<?php

declare(strict_types=1);



namespace Jose\Component\Core;

use function array_key_exists;
use InvalidArgumentException;

class AlgorithmManager
{
    
    private $algorithms = [];

    
    public function __construct(array $algorithms)
    {
        foreach ($algorithms as $algorithm) {
            $this->add($algorithm);
        }
    }

    
    public function has(string $algorithm): bool
    {
        return array_key_exists($algorithm, $this->algorithms);
    }

    
    public function list(): array
    {
        return array_keys($this->algorithms);
    }

    
    public function get(string $algorithm): Algorithm
    {
        if (!$this->has($algorithm)) {
            throw new InvalidArgumentException(sprintf('The algorithm "%s" is not supported.', $algorithm));
        }

        return $this->algorithms[$algorithm];
    }

    
    public function add(Algorithm $algorithm): void
    {
        $name = $algorithm->name();
        $this->algorithms[$name] = $algorithm;
    }
}
