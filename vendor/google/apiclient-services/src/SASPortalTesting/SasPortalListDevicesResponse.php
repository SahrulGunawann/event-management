<?php


namespace Google\Service\SASPortalTesting;

class SasPortalListDevicesResponse extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = SasPortalDevice::class;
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


class_alias(SasPortalListDevicesResponse::class, 'Google_Service_SASPortalTesting_SasPortalListDevicesResponse');
