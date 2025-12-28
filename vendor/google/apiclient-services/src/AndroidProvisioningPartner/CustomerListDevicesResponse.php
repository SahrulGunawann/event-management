<?php


namespace Google\Service\AndroidProvisioningPartner;

class CustomerListDevicesResponse extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = Device::class;
  protected $devicesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDevices($devices)
  {
    $this->devices = $devices;
  }
  
  public function getDevices()
  {
    return $this->devices;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(CustomerListDevicesResponse::class, 'Google_Service_AndroidProvisioningPartner_CustomerListDevicesResponse');
