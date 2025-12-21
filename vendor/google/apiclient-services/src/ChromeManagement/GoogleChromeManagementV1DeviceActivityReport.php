<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1DeviceActivityReport extends \Google\Model
{
  
  public const DEVICE_ACTIVITY_STATE_DEVICE_ACTIVITY_STATE_UNSPECIFIED = 'DEVICE_ACTIVITY_STATE_UNSPECIFIED';
  
  public const DEVICE_ACTIVITY_STATE_ACTIVE = 'ACTIVE';
  
  public const DEVICE_ACTIVITY_STATE_IDLE = 'IDLE';
  
  public const DEVICE_ACTIVITY_STATE_LOCKED = 'LOCKED';
  
  public $deviceActivityState;
  
  public $reportTime;

  
  public function setDeviceActivityState($deviceActivityState)
  {
    $this->deviceActivityState = $deviceActivityState;
  }
  
  public function getDeviceActivityState()
  {
    return $this->deviceActivityState;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
}


class_alias(GoogleChromeManagementV1DeviceActivityReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1DeviceActivityReport');
