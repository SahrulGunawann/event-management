<?php

declare(strict_types=1);



namespace Jose\Component\Core;

interface JWT
{
    
    public function getPayload(): ?string;
}
