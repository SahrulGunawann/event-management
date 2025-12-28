<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeAppRequestsResponse extends \Google\Collection
{
  protected $collection_key = 'requestedApps';
  
  public $nextPageToken;
  protected $requestedAppsType = GoogleChromeManagementV1ChromeAppRequest::class;
  protected $requestedAppsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRequestedApps($requestedApps)
  {
    $this->requestedApps = $requestedApps;
  }
  
  public function getRequestedApps()
  {
    return $this->requestedApps;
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


class_alias(GoogleChromeManagementV1CountChromeAppRequestsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeAppRequestsResponse');
