<?php


namespace Google\Service\CloudIot;

class DeviceConfig extends \Google\Model
{
  
  public $binaryData;
  
  public $cloudUpdateTime;
  
  public $deviceAckTime;
  
  public $version;

  
  public function setBinaryData($binaryData)
  {
    $this->binaryData = $binaryData;
  }
  
  public function getBinaryData()
  {
    return $this->binaryData;
  }
  
  public function setCloudUpdateTime($cloudUpdateTime)
  {
    $this->cloudUpdateTime = $cloudUpdateTime;
  }
  
  public function getCloudUpdateTime()
  {
    return $this->cloudUpdateTime;
  }
  
  public function setDeviceAckTime($deviceAckTime)
  {
    $this->deviceAckTime = $deviceAckTime;
  }
  
  public function getDeviceAckTime()
  {
    return $this->deviceAckTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(DeviceConfig::class, 'Google_Service_CloudIot_DeviceConfig');
