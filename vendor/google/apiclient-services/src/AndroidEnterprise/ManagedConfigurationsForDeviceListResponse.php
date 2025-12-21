<?php


namespace Google\Service\AndroidEnterprise;

class ManagedConfigurationsForDeviceListResponse extends \Google\Collection
{
  protected $collection_key = 'managedConfigurationForDevice';
  protected $managedConfigurationForDeviceType = ManagedConfiguration::class;
  protected $managedConfigurationForDeviceDataType = 'array';

  
  public function setManagedConfigurationForDevice($managedConfigurationForDevice)
  {
    $this->managedConfigurationForDevice = $managedConfigurationForDevice;
  }
  
  public function getManagedConfigurationForDevice()
  {
    return $this->managedConfigurationForDevice;
  }
}


class_alias(ManagedConfigurationsForDeviceListResponse::class, 'Google_Service_AndroidEnterprise_ManagedConfigurationsForDeviceListResponse');
