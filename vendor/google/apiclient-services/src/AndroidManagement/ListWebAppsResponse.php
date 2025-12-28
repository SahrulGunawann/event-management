<?php


namespace Google\Service\AndroidManagement;

class ListWebAppsResponse extends \Google\Collection
{
  protected $collection_key = 'webApps';
  
  public $nextPageToken;
  protected $webAppsType = WebApp::class;
  protected $webAppsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWebApps($webApps)
  {
    $this->webApps = $webApps;
  }
  
  public function getWebApps()
  {
    return $this->webApps;
  }
}


class_alias(ListWebAppsResponse::class, 'Google_Service_AndroidManagement_ListWebAppsResponse');
