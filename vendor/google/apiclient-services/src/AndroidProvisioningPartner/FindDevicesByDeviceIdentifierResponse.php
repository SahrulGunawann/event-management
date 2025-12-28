<?php


namespace Google\Service\AndroidProvisioningPartner;

class FindDevicesByDeviceIdentifierResponse extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = Device::class;
  protected $devicesDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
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
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(FindDevicesByDeviceIdentifierResponse::class, 'Google_Service_AndroidProvisioningPartner_FindDevicesByDeviceIdentifierResponse');
