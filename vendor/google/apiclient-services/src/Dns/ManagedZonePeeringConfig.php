<?php


namespace Google\Service\Dns;

class ManagedZonePeeringConfig extends \Google\Model
{
  
  public $kind;
  protected $targetNetworkType = ManagedZonePeeringConfigTargetNetwork::class;
  protected $targetNetworkDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTargetNetwork(ManagedZonePeeringConfigTargetNetwork $targetNetwork)
  {
    $this->targetNetwork = $targetNetwork;
  }
  
  public function getTargetNetwork()
  {
    return $this->targetNetwork;
  }
}


class_alias(ManagedZonePeeringConfig::class, 'Google_Service_Dns_ManagedZonePeeringConfig');
