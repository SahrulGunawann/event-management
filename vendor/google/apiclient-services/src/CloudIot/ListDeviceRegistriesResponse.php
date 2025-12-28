<?php


namespace Google\Service\CloudIot;

class ListDeviceRegistriesResponse extends \Google\Collection
{
  protected $collection_key = 'deviceRegistries';
  protected $deviceRegistriesType = DeviceRegistry::class;
  protected $deviceRegistriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeviceRegistries($deviceRegistries)
  {
    $this->deviceRegistries = $deviceRegistries;
  }
  
  public function getDeviceRegistries()
  {
    return $this->deviceRegistries;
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


class_alias(ListDeviceRegistriesResponse::class, 'Google_Service_CloudIot_ListDeviceRegistriesResponse');
