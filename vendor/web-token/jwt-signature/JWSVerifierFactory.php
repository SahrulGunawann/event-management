<?php

declare(strict_types=1);



namespace Jose\Component\Signature;

use Jose\Component\Core\AlgorithmManagerFactory;

class JWSVerifierFactory
{
    
    private $algorithmManagerFactory;

    public function __construct(AlgorithmManagerFactory $algorithmManagerFactory)
    {
        $this->algorithmManagerFactory = $algorithmManagerFactory;
    }

    
    public function create(array $algorithms): JWSVerifier
    {
        $algorithmManager = $this->algorithmManagerFactory->create($algorithms);

        return new JWSVerifier($algorithmManager);
    }
}
