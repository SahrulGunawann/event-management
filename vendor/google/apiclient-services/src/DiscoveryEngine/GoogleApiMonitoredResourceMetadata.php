<?php


namespace Google\Service\DiscoveryEngine;

class GoogleApiMonitoredResourceMetadata extends \Google\Model
{
  
  public $systemLabels;
  
  public $userLabels;

  
  public function setSystemLabels($systemLabels)
  {
    $this->systemLabels = $systemLabels;
  }
  
  public function getSystemLabels()
  {
    return $this->systemLabels;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(GoogleApiMonitoredResourceMetadata::class, 'Google_Service_DiscoveryEngine_GoogleApiMonitoredResourceMetadata');
