<?php


namespace Google\Service\AndroidManagement;

class RequestDeviceInfoParams extends \Google\Model
{
  
  public const DEVICE_INFO_DEVICE_INFO_UNSPECIFIED = 'DEVICE_INFO_UNSPECIFIED';
  
  public const DEVICE_INFO_EID = 'EID';
  
  public $deviceInfo;

  
  public function setDeviceInfo($deviceInfo)
  {
    $this->deviceInfo = $deviceInfo;
  }
  
  public function getDeviceInfo()
  {
    return $this->deviceInfo;
  }
}


class_alias(RequestDeviceInfoParams::class, 'Google_Service_AndroidManagement_RequestDeviceInfoParams');
