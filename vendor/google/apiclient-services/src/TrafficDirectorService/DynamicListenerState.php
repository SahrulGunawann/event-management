<?php


namespace Google\Service\TrafficDirectorService;

class DynamicListenerState extends \Google\Model
{
  
  public $lastUpdated;
  
  public $listener;
  
  public $versionInfo;

  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setListener($listener)
  {
    $this->listener = $listener;
  }
  
  public function getListener()
  {
    return $this->listener;
  }
  
  public function setVersionInfo($versionInfo)
  {
    $this->versionInfo = $versionInfo;
  }
  
  public function getVersionInfo()
  {
    return $this->versionInfo;
  }
}


class_alias(DynamicListenerState::class, 'Google_Service_TrafficDirectorService_DynamicListenerState');
