<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1FetchDevicesRequestingExtensionResponse extends \Google\Collection
{
  protected $collection_key = 'deviceDetails';
  protected $deviceDetailsType = GoogleChromeManagementV1DeviceRequestingExtensionDetails::class;
  protected $deviceDetailsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setDeviceDetails($deviceDetails)
  {
    $this->deviceDetails = $deviceDetails;
  }
  
  public function getDeviceDetails()
  {
    return $this->deviceDetails;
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


class_alias(GoogleChromeManagementV1FetchDevicesRequestingExtensionResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1FetchDevicesRequestingExtensionResponse');
