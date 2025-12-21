<?php


namespace Google\Service\VersionHistory;

class ListPlatformsResponse extends \Google\Collection
{
  protected $collection_key = 'platforms';
  
  public $nextPageToken;
  protected $platformsType = Platform::class;
  protected $platformsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlatforms($platforms)
  {
    $this->platforms = $platforms;
  }
  
  public function getPlatforms()
  {
    return $this->platforms;
  }
}


class_alias(ListPlatformsResponse::class, 'Google_Service_VersionHistory_ListPlatformsResponse');
