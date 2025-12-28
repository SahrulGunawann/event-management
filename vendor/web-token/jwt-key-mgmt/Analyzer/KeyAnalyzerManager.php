<?php

declare(strict_types=1);



namespace Jose\Component\KeyManagement\Analyzer;

use Jose\Component\Core\JWK;

class KeyAnalyzerManager
{
    
    private $analyzers = [];

    
    public function add(KeyAnalyzer $analyzer): void
    {
        $this->analyzers[] = $analyzer;
    }

    
    public function analyze(JWK $jwk): MessageBag
    {
        $bag = new MessageBag();
        foreach ($this->analyzers as $analyzer) {
            $analyzer->analyze($jwk, $bag);
        }

        return $bag;
    }
}
