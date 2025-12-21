<?php

declare(strict_types=1);



namespace Jose\Component\Signature;

use Jose\Component\Core\AlgorithmManagerFactory;

class JWSBuilderFactory
{
    
    private $signatureAlgorithmManagerFactory;

    public function __construct(AlgorithmManagerFactory $signatureAlgorithmManagerFactory)
    {
        $this->signatureAlgorithmManagerFactory = $signatureAlgorithmManagerFactory;
    }

    
    public function create(array $algorithms): JWSBuilder
    {
        $algorithmManager = $this->signatureAlgorithmManagerFactory->create($algorithms);

        return new JWSBuilder($algorithmManager);
    }
}
