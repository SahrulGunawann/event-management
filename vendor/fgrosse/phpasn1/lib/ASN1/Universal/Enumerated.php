<?php


namespace FG\ASN1\Universal;

use FG\ASN1\Identifier;

class Enumerated extends Integer
{
    public function getType()
    {
        return Identifier::ENUMERATED;
    }
}
