<?php


namespace Google\Service\PlayIntegrity;

class RecentDeviceActivity extends \Google\Model
{
  
  public const DEVICE_ACTIVITY_LEVEL_DEVICE_ACTIVITY_LEVEL_UNSPECIFIED = 'DEVICE_ACTIVITY_LEVEL_UNSPECIFIED';
  
  public const DEVICE_ACTIVITY_LEVEL_UNEVALUATED = 'UNEVALUATED';
  
  public const DEVICE_ACTIVITY_LEVEL_LEVEL_1 = 'LEVEL_1';
  
  public const DEVICE_ACTIVITY_LEVEL_LEVEL_2 = 'LEVEL_2';
  
  public const DEVICE_ACTIVITY_LEVEL_LEVEL_3 = 'LEVEL_3';
  
  public const DEVICE_ACTIVITY_LEVEL_LEVEL_4 = 'LEVEL_4';
  
  public $deviceActivityLevel;

  
  public function setDeviceActivityLevel($deviceActivityLevel)
  {
    $this->deviceActivityLevel = $deviceActivityLevel;
  }
  
  public function getDeviceActivityLevel()
  {
    return $this->deviceActivityLevel;
  }
}


class_alias(RecentDeviceActivity::class, 'Google_Service_PlayIntegrity_RecentDeviceActivity');
