<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TouchScreenInfo extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = GoogleChromeManagementV1TouchScreenDevice::class;
  protected $devicesDataType = 'array';
  
  public $touchpadLibrary;

  
  public function setDevices($devices)
  {
    $this->devices = $devices;
  }
  
  public function getDevices()
  {
    return $this->devices;
  }
  
  public function setTouchpadLibrary($touchpadLibrary)
  {
    $this->touchpadLibrary = $touchpadLibrary;
  }
  
  public function getTouchpadLibrary()
  {
    return $this->touchpadLibrary;
  }
}


class_alias(GoogleChromeManagementV1TouchScreenInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TouchScreenInfo');
