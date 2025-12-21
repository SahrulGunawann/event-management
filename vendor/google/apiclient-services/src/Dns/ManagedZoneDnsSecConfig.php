<?php


namespace Google\Service\Dns;

class ManagedZoneDnsSecConfig extends \Google\Collection
{
  
  public const NON_EXISTENCE_nsec = 'nsec';
  
  public const NON_EXISTENCE_nsec3 = 'nsec3';
  
  public const STATE_off = 'off';
  
  public const STATE_on = 'on';
  
  public const STATE_transfer = 'transfer';
  protected $collection_key = 'defaultKeySpecs';
  protected $defaultKeySpecsType = DnsKeySpec::class;
  protected $defaultKeySpecsDataType = 'array';
  
  public $kind;
  
  public $nonExistence;
  
  public $state;

  
  public function setDefaultKeySpecs($defaultKeySpecs)
  {
    $this->defaultKeySpecs = $defaultKeySpecs;
  }
  
  public function getDefaultKeySpecs()
  {
    return $this->defaultKeySpecs;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNonExistence($nonExistence)
  {
    $this->nonExistence = $nonExistence;
  }
  
  public function getNonExistence()
  {
    return $this->nonExistence;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ManagedZoneDnsSecConfig::class, 'Google_Service_Dns_ManagedZoneDnsSecConfig');
