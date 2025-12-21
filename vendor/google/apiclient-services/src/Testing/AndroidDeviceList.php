<?php


namespace Google\Service\Testing;

class AndroidDeviceList extends \Google\Collection
{
  protected $collection_key = 'androidDevices';
  protected $androidDevicesType = AndroidDevice::class;
  protected $androidDevicesDataType = 'array';

  
  public function setAndroidDevices($androidDevices)
  {
    $this->androidDevices = $androidDevices;
  }
  
  public function getAndroidDevices()
  {
    return $this->androidDevices;
  }
}


class_alias(AndroidDeviceList::class, 'Google_Service_Testing_AndroidDeviceList');
