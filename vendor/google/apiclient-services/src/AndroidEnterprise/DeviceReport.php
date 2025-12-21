<?php


namespace Google\Service\AndroidEnterprise;

class DeviceReport extends \Google\Collection
{
  protected $collection_key = 'appState';
  protected $appStateType = AppState::class;
  protected $appStateDataType = 'array';
  
  public $lastUpdatedTimestampMillis;

  
  public function setAppState($appState)
  {
    $this->appState = $appState;
  }
  
  public function getAppState()
  {
    return $this->appState;
  }
  
  public function setLastUpdatedTimestampMillis($lastUpdatedTimestampMillis)
  {
    $this->lastUpdatedTimestampMillis = $lastUpdatedTimestampMillis;
  }
  
  public function getLastUpdatedTimestampMillis()
  {
    return $this->lastUpdatedTimestampMillis;
  }
}


class_alias(DeviceReport::class, 'Google_Service_AndroidEnterprise_DeviceReport');
