<?php


namespace Google\Service\DisplayVideo;

class DeviceTypeTargetingOptionDetails extends \Google\Model
{
  
  public const DEVICE_TYPE_DEVICE_TYPE_UNSPECIFIED = 'DEVICE_TYPE_UNSPECIFIED';
  
  public const DEVICE_TYPE_DEVICE_TYPE_COMPUTER = 'DEVICE_TYPE_COMPUTER';
  
  public const DEVICE_TYPE_DEVICE_TYPE_CONNECTED_TV = 'DEVICE_TYPE_CONNECTED_TV';
  
  public const DEVICE_TYPE_DEVICE_TYPE_SMART_PHONE = 'DEVICE_TYPE_SMART_PHONE';
  
  public const DEVICE_TYPE_DEVICE_TYPE_TABLET = 'DEVICE_TYPE_TABLET';
  
  public const DEVICE_TYPE_DEVICE_TYPE_CONNECTED_DEVICE = 'DEVICE_TYPE_CONNECTED_DEVICE';
  
  public $deviceType;

  
  public function setDeviceType($deviceType)
  {
    $this->deviceType = $deviceType;
  }
  
  public function getDeviceType()
  {
    return $this->deviceType;
  }
}


class_alias(DeviceTypeTargetingOptionDetails::class, 'Google_Service_DisplayVideo_DeviceTypeTargetingOptionDetails');
