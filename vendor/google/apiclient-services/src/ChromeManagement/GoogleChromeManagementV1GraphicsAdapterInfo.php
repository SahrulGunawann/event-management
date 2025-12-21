<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1GraphicsAdapterInfo extends \Google\Model
{
  
  public $adapter;
  
  public $deviceId;
  
  public $driverVersion;

  
  public function setAdapter($adapter)
  {
    $this->adapter = $adapter;
  }
  
  public function getAdapter()
  {
    return $this->adapter;
  }
  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDriverVersion($driverVersion)
  {
    $this->driverVersion = $driverVersion;
  }
  
  public function getDriverVersion()
  {
    return $this->driverVersion;
  }
}


class_alias(GoogleChromeManagementV1GraphicsAdapterInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1GraphicsAdapterInfo');
