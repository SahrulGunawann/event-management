<?php


namespace Google\Service\NetworkManagement;

class ListWebPathsResponse extends \Google\Collection
{
  protected $collection_key = 'webPaths';
  
  public $nextPageToken;
  protected $webPathsType = WebPath::class;
  protected $webPathsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWebPaths($webPaths)
  {
    $this->webPaths = $webPaths;
  }
  
  public function getWebPaths()
  {
    return $this->webPaths;
  }
}


class_alias(ListWebPathsResponse::class, 'Google_Service_NetworkManagement_ListWebPathsResponse');
