<?php

declare(strict_types=1);



namespace Jose\Component\Core\Util\Ecc;




class PublicKey
{
    
    private $point;

    public function __construct(Point $point)
    {
        $this->point = $point;
    }

    public function getPoint(): Point
    {
        return $this->point;
    }
}
