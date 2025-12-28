<?php


namespace FG\Utility;


abstract class BigInteger
{
    
    private static $_prefer;

    public static function setPrefer($prefer = null)
    {
        self::$_prefer = $prefer;
    }

    
    public static function create($val)
    {
        if (self::$_prefer) {
            switch (self::$_prefer) {
                case 'gmp':
                    $ret = new BigIntegerGmp();
                    break;
                case 'bcmath':
                    $ret = new BigIntegerBcmath();
                    break;
                default:
                    throw new \UnexpectedValueException('Unknown number implementation: ' . self::$_prefer);
            }
        }
        else {
            
            if (function_exists('gmp_add')) {
                $ret = new BigIntegerGmp();
            }
            elseif (function_exists('bcadd')) {
                $ret = new BigIntegerBcmath();
            } else {
                throw new \RuntimeException('Requires GMP or bcmath extension.');
            }
        }

        if (is_int($val)) {
            $ret->_fromInteger($val);
        }
        else {
            
            $val = (string)$val;

            
            if (!preg_match('/^-?[0-9]+$/', $val)) {
                throw new \InvalidArgumentException('Expects a string representation of an integer.');
            }
            $ret->_fromString($val);
        }

        return $ret;
    }

    
    protected function __construct()
    {

    }

    
    abstract public function __clone();

    
    abstract protected function _fromString($str);

    
    abstract protected function _fromInteger($integer);

    
    abstract public function __toString();

    

    
    abstract public function toInteger();

    
    abstract public function isNegative();

    
    abstract public function compare($number);

    

    
    abstract public function add($b);

    
    abstract public function subtract($b);

    
    abstract public function multiply($b);

    
    abstract public function modulus($b);

    
    abstract public function toPower($b);

    
    abstract public function shiftRight($bits = 8);

    
    abstract public function shiftLeft($bits = 8);

    
    abstract public function absoluteValue();
}
