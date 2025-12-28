<?php


namespace FG\ASN1\Universal;

use FG\ASN1\Construct;
use FG\ASN1\Parsable;
use FG\ASN1\Identifier;

class Sequence extends Construct implements Parsable
{
    public function getType()
    {
        return Identifier::SEQUENCE;
    }
}
