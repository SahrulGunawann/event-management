<?php


namespace Google\Auth\Cache;

use Psr\Cache\CacheItemInterface;


final class TypedItem implements CacheItemInterface
{
    
    private mixed $value;

    
    private ?\DateTimeInterface $expiration;

    
    private bool $isHit = false;

    
    public function __construct(
        private string $key
    ) {
        $this->key = $key;
        $this->expiration = null;
    }

    
    public function getKey(): string
    {
        return $this->key;
    }

    
    public function get(): mixed
    {
        return $this->isHit() ? $this->value : null;
    }

    
    public function isHit(): bool
    {
        if (!$this->isHit) {
            return false;
        }

        if ($this->expiration === null) {
            return true;
        }

        return $this->currentTime()->getTimestamp() < $this->expiration->getTimestamp();
    }

    
    public function set(mixed $value): static
    {
        $this->isHit = true;
        $this->value = $value;

        return $this;
    }

    
    public function expiresAt($expiration): static
    {
        if ($this->isValidExpiration($expiration)) {
            $this->expiration = $expiration;

            return $this;
        }

        $error = sprintf(
            'Argument 1 passed to %s::expiresAt() must implement interface DateTimeInterface, %s given',
            get_class($this),
            gettype($expiration)
        );

        throw new \TypeError($error);
    }

    
    public function expiresAfter($time): static
    {
        if (is_int($time)) {
            $this->expiration = $this->currentTime()->add(new \DateInterval("PT{$time}S"));
        } elseif ($time instanceof \DateInterval) {
            $this->expiration = $this->currentTime()->add($time);
        } elseif ($time === null) {
            $this->expiration = $time;
        } else {
            $message = 'Argument 1 passed to %s::expiresAfter() must be an ' .
                       'instance of DateInterval or of the type integer, %s given';
            $error = sprintf($message, get_class($this), gettype($time));

            throw new \TypeError($error);
        }

        return $this;
    }

    
    private function isValidExpiration($expiration)
    {
        if ($expiration === null) {
            return true;
        }

        
        
        
        if ($expiration instanceof \DateTimeInterface) {
            return true;
        }

        return false;
    }

    
    protected function currentTime()
    {
        return new \DateTime('now', new \DateTimeZone('UTC'));
    }
}
