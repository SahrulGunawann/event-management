<?php


namespace Google\Service\AndroidProvisioningPartner;

class ClaimDeviceResponse extends \Google\Model
{
  
  public $deviceId;
  
  public $deviceName;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
}


class_alias(ClaimDeviceResponse::class, 'Google_Service_AndroidProvisioningPartner_ClaimDeviceResponse');
