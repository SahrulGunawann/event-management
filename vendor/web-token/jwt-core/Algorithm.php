<?php

declare(strict_types=1);



namespace Jose\Component\Core;

interface Algorithm
{
    
    public function name(): string;

    
    public function allowedKeyTypes(): array;
}
