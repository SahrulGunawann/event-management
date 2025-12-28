<?php


namespace FG\ASN1\Universal;

use FG\ASN1\Identifier;

class Set extends Sequence
{
    public function getType()
    {
        return Identifier::SET;
    }
}
