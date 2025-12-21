<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1p1beta1RunAssetDiscoveryResponse extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_SUPERSEDED = 'SUPERSEDED';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public $duration;
  
  public $state;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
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


class_alias(GoogleCloudSecuritycenterV1p1beta1RunAssetDiscoveryResponse::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1p1beta1RunAssetDiscoveryResponse');
