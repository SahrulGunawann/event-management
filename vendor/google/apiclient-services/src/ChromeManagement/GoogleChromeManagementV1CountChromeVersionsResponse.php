<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'browserVersions';
  protected $browserVersionsType = GoogleChromeManagementV1BrowserVersion::class;
  protected $browserVersionsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setBrowserVersions($browserVersions)
  {
    $this->browserVersions = $browserVersions;
  }
  
  public function getBrowserVersions()
  {
    return $this->browserVersions;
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


class_alias(GoogleChromeManagementV1CountChromeVersionsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeVersionsResponse');
