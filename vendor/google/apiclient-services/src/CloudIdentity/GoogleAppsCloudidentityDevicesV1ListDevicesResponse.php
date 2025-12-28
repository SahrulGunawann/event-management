<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1ListDevicesResponse extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = GoogleAppsCloudidentityDevicesV1Device::class;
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


class_alias(GoogleAppsCloudidentityDevicesV1ListDevicesResponse::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1ListDevicesResponse');
