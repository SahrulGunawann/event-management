<?php


namespace Google\Service\Testing;

class IosDeviceList extends \Google\Collection
{
  protected $collection_key = 'iosDevices';
  protected $iosDevicesType = IosDevice::class;
  protected $iosDevicesDataType = 'array';

  
  public function setIosDevices($iosDevices)
  {
    $this->iosDevices = $iosDevices;
  }
  
  public function getIosDevices()
  {
    return $this->iosDevices;
  }
}


class_alias(IosDeviceList::class, 'Google_Service_Testing_IosDeviceList');
