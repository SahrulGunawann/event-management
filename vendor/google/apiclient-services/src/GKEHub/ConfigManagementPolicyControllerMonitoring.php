<?php


namespace Google\Service\GKEHub;

class ConfigManagementPolicyControllerMonitoring extends \Google\Collection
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


class_alias(ConfigManagementPolicyControllerMonitoring::class, 'Google_Service_GKEHub_ConfigManagementPolicyControllerMonitoring');
