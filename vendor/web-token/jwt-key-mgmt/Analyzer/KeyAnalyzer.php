<?php

declare(strict_types=1);



namespace Jose\Component\KeyManagement\Analyzer;

use Jose\Component\Core\JWK;

interface KeyAnalyzer
{
    
    public function analyze(JWK $jwk, MessageBag $bag): void;
}
