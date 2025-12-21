<?php

declare(strict_types=1);



namespace Jose\Component\Signature\Algorithm;

use Jose\Component\Core\Algorithm;
use Jose\Component\Core\JWK;

interface MacAlgorithm extends Algorithm
{
    
    public function hash(JWK $key, string $input): string;

    
    public function verify(JWK $key, string $input, string $signature): bool;
}
