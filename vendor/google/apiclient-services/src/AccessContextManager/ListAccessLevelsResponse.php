<?php


namespace Google\Service\AccessContextManager;

class ListAccessLevelsResponse extends \Google\Collection
{
  protected $collection_key = 'accessLevels';
  protected $accessLevelsType = AccessLevel::class;
  protected $accessLevelsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccessLevels($accessLevels)
  {
    $this->accessLevels = $accessLevels;
  }
  
  public function getAccessLevels()
  {
    return $this->accessLevels;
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


class_alias(ListAccessLevelsResponse::class, 'Google_Service_AccessContextManager_ListAccessLevelsResponse');
