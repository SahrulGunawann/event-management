<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1DeviceInfo extends \Google\Model
{
  
  public const DEVICE_TYPE_DEVICE_TYPE_UNSPECIFIED = 'DEVICE_TYPE_UNSPECIFIED';
  
  public const DEVICE_TYPE_CHROME_BROWSER = 'CHROME_BROWSER';
  
  public $affiliatedDeviceId;
  
  public $deviceType;
  
  public $hostname;
  
  public $machine;

  
  public function setAffiliatedDeviceId($affiliatedDeviceId)
  {
    $this->affiliatedDeviceId = $affiliatedDeviceId;
  }
  
  public function getAffiliatedDeviceId()
  {
    return $this->affiliatedDeviceId;
  }
  
  public function setDeviceType($deviceType)
  {
    $this->deviceType = $deviceType;
  }
  
  public function getDeviceType()
  {
    return $this->deviceType;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setMachine($machine)
  {
    $this->machine = $machine;
  }
  
  public function getMachine()
  {
    return $this->machine;
  }
}


class_alias(GoogleChromeManagementVersionsV1DeviceInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1DeviceInfo');
