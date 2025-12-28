<?php

declare(strict_types=1);



namespace Jose\Component\Core\Util\Ecc;

use Brick\Math\BigInteger;




class PrivateKey
{
    
    private $secret;

    private function __construct(BigInteger $secret)
    {
        $this->secret = $secret;
    }

    public static function create(BigInteger $secret): self
    {
        return new self($secret);
    }

    public function getSecret(): BigInteger
    {
        return $this->secret;
    }
}
