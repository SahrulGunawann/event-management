<?php
declare(strict_types=1);
namespace ParagonIE\ConstantTime;

use SensitiveParameter;




interface EncoderInterface
{
    
    public static function encode(
        #[SensitiveParameter]
        string $binString
    ): string;

    
    public static function decode(
        #[SensitiveParameter]
        string $encodedString,
        bool $strictPadding = false
    ): string;
}
