<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1Device extends \Google\Model
{
  
  public $deviceId;
  
  public $machine;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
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


class_alias(GoogleChromeManagementV1Device::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1Device');
