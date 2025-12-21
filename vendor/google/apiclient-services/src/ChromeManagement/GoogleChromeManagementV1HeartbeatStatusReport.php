<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1HeartbeatStatusReport extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_ONLINE = 'ONLINE';
  
  public const STATE_OFFLINE = 'OFFLINE';
  
  public const STATE_DEVICE_OUTDATED = 'DEVICE_OUTDATED';
  
  public $reportTime;
  
  public $state;

  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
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


class_alias(GoogleChromeManagementV1HeartbeatStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1HeartbeatStatusReport');
