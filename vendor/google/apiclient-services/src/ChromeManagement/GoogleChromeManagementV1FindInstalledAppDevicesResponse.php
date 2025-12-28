<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1FindInstalledAppDevicesResponse extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = GoogleChromeManagementV1Device::class;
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


class_alias(GoogleChromeManagementV1FindInstalledAppDevicesResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1FindInstalledAppDevicesResponse');
