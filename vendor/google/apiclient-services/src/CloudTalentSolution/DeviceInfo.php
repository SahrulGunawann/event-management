<?php


namespace Google\Service\CloudTalentSolution;

class DeviceInfo extends \Google\Model
{
  
  public const DEVICE_TYPE_DEVICE_TYPE_UNSPECIFIED = 'DEVICE_TYPE_UNSPECIFIED';
  
  public const DEVICE_TYPE_WEB = 'WEB';
  
  public const DEVICE_TYPE_MOBILE_WEB = 'MOBILE_WEB';
  
  public const DEVICE_TYPE_ANDROID = 'ANDROID';
  
  public const DEVICE_TYPE_IOS = 'IOS';
  
  public const DEVICE_TYPE_BOT = 'BOT';
  
  public const DEVICE_TYPE_OTHER = 'OTHER';
  
  public $deviceType;
  
  public $id;

  
  public function setDeviceType($deviceType)
  {
    $this->deviceType = $deviceType;
  }
  
  public function getDeviceType()
  {
    return $this->deviceType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(DeviceInfo::class, 'Google_Service_CloudTalentSolution_DeviceInfo');
