<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ListChromeBrowserProfileCommandsResponse extends \Google\Collection
{
  protected $collection_key = 'chromeBrowserProfileCommands';
  protected $chromeBrowserProfileCommandsType = GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand::class;
  protected $chromeBrowserProfileCommandsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setChromeBrowserProfileCommands($chromeBrowserProfileCommands)
  {
    $this->chromeBrowserProfileCommands = $chromeBrowserProfileCommands;
  }
  
  public function getChromeBrowserProfileCommands()
  {
    return $this->chromeBrowserProfileCommands;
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


class_alias(GoogleChromeManagementVersionsV1ListChromeBrowserProfileCommandsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ListChromeBrowserProfileCommandsResponse');
