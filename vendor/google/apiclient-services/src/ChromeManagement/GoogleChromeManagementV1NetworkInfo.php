<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1NetworkInfo extends \Google\Collection
{
  protected $collection_key = 'networkDevices';
  protected $networkDevicesType = GoogleChromeManagementV1NetworkDevice::class;
  protected $networkDevicesDataType = 'array';

  
  public function setNetworkDevices($networkDevices)
  {
    $this->networkDevices = $networkDevices;
  }
  
  public function getNetworkDevices()
  {
    return $this->networkDevices;
  }
}


class_alias(GoogleChromeManagementV1NetworkInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1NetworkInfo');
