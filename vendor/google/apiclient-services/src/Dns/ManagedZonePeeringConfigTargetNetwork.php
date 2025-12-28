<?php


namespace Google\Service\Dns;

class ManagedZonePeeringConfigTargetNetwork extends \Google\Model
{
  
  public $deactivateTime;
  
  public $kind;
  
  public $networkUrl;

  
  public function setDeactivateTime($deactivateTime)
  {
    $this->deactivateTime = $deactivateTime;
  }
  
  public function getDeactivateTime()
  {
    return $this->deactivateTime;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNetworkUrl($networkUrl)
  {
    $this->networkUrl = $networkUrl;
  }
  
  public function getNetworkUrl()
  {
    return $this->networkUrl;
  }
}


class_alias(ManagedZonePeeringConfigTargetNetwork::class, 'Google_Service_Dns_ManagedZonePeeringConfigTargetNetwork');
