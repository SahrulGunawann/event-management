<?php


namespace Google\Service\AndroidProvisioningPartner;

class CustomerRemoveConfigurationRequest extends \Google\Model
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


class_alias(CustomerRemoveConfigurationRequest::class, 'Google_Service_AndroidProvisioningPartner_CustomerRemoveConfigurationRequest');
