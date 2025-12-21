<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountInstalledAppsResponse extends \Google\Collection
{
  protected $collection_key = 'installedApps';
  protected $installedAppsType = GoogleChromeManagementV1InstalledApp::class;
  protected $installedAppsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setInstalledApps($installedApps)
  {
    $this->installedApps = $installedApps;
  }
  
  public function getInstalledApps()
  {
    return $this->installedApps;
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


class_alias(GoogleChromeManagementV1CountInstalledAppsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountInstalledAppsResponse');
