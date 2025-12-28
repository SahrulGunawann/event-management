<?php


namespace Google\Service\GKEHub;

class PolicyControllerMonitoringConfig extends \Google\Collection
{
  protected $collection_key = 'backends';
  
  public $backends;

  
  public function setBackends($backends)
  {
    $this->backends = $backends;
  }
  
  public function getBackends()
  {
    return $this->backends;
  }
}


class_alias(PolicyControllerMonitoringConfig::class, 'Google_Service_GKEHub_PolicyControllerMonitoringConfig');
