<?php


namespace Google\Service\AndroidProvisioningPartner;

class CustomerUnclaimDeviceRequest extends \Google\Model
{
  protected $deviceType = DeviceReference::class;
  protected $deviceDataType = '';

  
  public function setDevice(DeviceReference $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
}


class_alias(CustomerUnclaimDeviceRequest::class, 'Google_Service_AndroidProvisioningPartner_CustomerUnclaimDeviceRequest');
