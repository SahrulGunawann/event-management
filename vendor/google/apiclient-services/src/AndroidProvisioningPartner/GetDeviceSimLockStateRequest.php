<?php


namespace Google\Service\AndroidProvisioningPartner;

class GetDeviceSimLockStateRequest extends \Google\Model
{
  protected $deviceIdentifierType = DeviceIdentifier::class;
  protected $deviceIdentifierDataType = '';

  
  public function setDeviceIdentifier(DeviceIdentifier $deviceIdentifier)
  {
    $this->deviceIdentifier = $deviceIdentifier;
  }
  
  public function getDeviceIdentifier()
  {
    return $this->deviceIdentifier;
  }
}


class_alias(GetDeviceSimLockStateRequest::class, 'Google_Service_AndroidProvisioningPartner_GetDeviceSimLockStateRequest');
