<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ListChromeBrowserProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'chromeBrowserProfiles';
  protected $chromeBrowserProfilesType = GoogleChromeManagementVersionsV1ChromeBrowserProfile::class;
  protected $chromeBrowserProfilesDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setChromeBrowserProfiles($chromeBrowserProfiles)
  {
    $this->chromeBrowserProfiles = $chromeBrowserProfiles;
  }
  
  public function getChromeBrowserProfiles()
  {
    return $this->chromeBrowserProfiles;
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


class_alias(GoogleChromeManagementVersionsV1ListChromeBrowserProfilesResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ListChromeBrowserProfilesResponse');
