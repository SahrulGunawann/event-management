<?php


namespace Google\Service\CloudIot;

class ListDevicesResponse extends \Google\Collection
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


class_alias(ListDevicesResponse::class, 'Google_Service_CloudIot_ListDevicesResponse');
