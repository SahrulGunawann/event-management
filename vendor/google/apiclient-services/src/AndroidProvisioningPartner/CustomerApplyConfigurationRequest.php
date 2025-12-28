<?php


namespace Google\Service\AndroidProvisioningPartner;

class CustomerApplyConfigurationRequest extends \Google\Model
{
  
  public $configuration;
  protected $deviceType = DeviceReference::class;
  protected $deviceDataType = '';

  
  public function setConfiguration($configuration)
  {
    $this->configuration = $configuration;
  }
  
  public function getConfiguration()
  {
    return $this->configuration;
  }
  
  public function setDevice(DeviceReference $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
}


class_alias(CustomerApplyConfigurationRequest::class, 'Google_Service_AndroidProvisioningPartner_CustomerApplyConfigurationRequest');
