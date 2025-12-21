<?php


namespace Google\Service\Dns;

class ManagedZoneForwardingConfig extends \Google\Collection
{
  protected $collection_key = 'targetNameServers';
  
  public $kind;
  protected $targetNameServersType = ManagedZoneForwardingConfigNameServerTarget::class;
  protected $targetNameServersDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTargetNameServers($targetNameServers)
  {
    $this->targetNameServers = $targetNameServers;
  }
  
  public function getTargetNameServers()
  {
    return $this->targetNameServers;
  }
}


class_alias(ManagedZoneForwardingConfig::class, 'Google_Service_Dns_ManagedZoneForwardingConfig');
