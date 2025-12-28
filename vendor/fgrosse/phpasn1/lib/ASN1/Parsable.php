<?php


namespace FG\ASN1;

use FG\ASN1\Exception\ParserException;


interface Parsable
{
    
    public static function fromBinary(&$binaryData, &$offsetIndex = null);
}
