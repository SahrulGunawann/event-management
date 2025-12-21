<?php
declare(strict_types=1);
namespace ParagonIE\ConstantTime;

use Override;
use function pack;




abstract class Base32Hex extends Base32
{
    
    #[Override]
    protected static function decode5Bits(int $src): int
    {
        $ret = -1;

        
        $ret += (((0x2f - $src) & ($src - 0x3a)) >> 8) & ($src - 47);

        
        $ret += (((0x60 - $src) & ($src - 0x77)) >> 8) & ($src - 86);

        return $ret;
    }

    
    #[Override]
    protected static function decode5BitsUpper(int $src): int
    {
        $ret = -1;

        
        $ret += (((0x2f - $src) & ($src - 0x3a)) >> 8) & ($src - 47);

        
        $ret += (((0x40 - $src) & ($src - 0x57)) >> 8) & ($src - 54);

        return $ret;
    }

    
    #[Override]
    protected static function encode5Bits(int $src): string
    {
        $src += 0x30;

        
        $src += ((0x39 - $src) >> 8) & 39;

        return pack('C', $src);
    }

    
    #[Override]
    protected static function encode5BitsUpper(int $src): string
    {
        $src += 0x30;

        
        $src += ((0x39 - $src) >> 8) & 7;

        return pack('C', $src);
    }
}