<?php


namespace Google\Service\Dns;

class DnsKeySpec extends \Google\Model
{
  public const ALGORITHM_rsasha1 = 'rsasha1';
  public const ALGORITHM_rsasha256 = 'rsasha256';
  public const ALGORITHM_rsasha512 = 'rsasha512';
  public const ALGORITHM_ecdsap256sha256 = 'ecdsap256sha256';
  public const ALGORITHM_ecdsap384sha384 = 'ecdsap384sha384';
  public const KEY_TYPE_keySigning = 'keySigning';
  public const KEY_TYPE_zoneSigning = 'zoneSigning';
  
  public $algorithm;
  
  public $keyLength;
  
  public $keyType;
  
  public $kind;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setKeyLength($keyLength)
  {
    $this->keyLength = $keyLength;
  }
  
  public function getKeyLength()
  {
    return $this->keyLength;
  }
  
  public function setKeyType($keyType)
  {
    $this->keyType = $keyType;
  }
  
  public function getKeyType()
  {
    return $this->keyType;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(DnsKeySpec::class, 'Google_Service_Dns_DnsKeySpec');
