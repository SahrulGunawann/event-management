<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ListTelemetryDevicesResponse extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = GoogleChromeManagementV1TelemetryDevice::class;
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


class_alias(GoogleChromeManagementV1ListTelemetryDevicesResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ListTelemetryDevicesResponse');
