<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1IdentityScheduleConfig extends \Google\Model
{
  protected $nextSyncTimeType = GoogleTypeDateTime::class;
  protected $nextSyncTimeDataType = '';
  
  public $refreshInterval;

  
  public function setNextSyncTime(GoogleTypeDateTime $nextSyncTime)
  {
    $this->nextSyncTime = $nextSyncTime;
  }
  
  public function getNextSyncTime()
  {
    return $this->nextSyncTime;
  }
  
  public function setRefreshInterval($refreshInterval)
  {
    $this->refreshInterval = $refreshInterval;
  }
  
  public function getRefreshInterval()
  {
    return $this->refreshInterval;
  }
}


class_alias(GoogleCloudDiscoveryengineV1IdentityScheduleConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1IdentityScheduleConfig');
