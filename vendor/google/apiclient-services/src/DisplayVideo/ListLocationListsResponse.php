<?php


namespace Google\Service\DisplayVideo;

class ListLocationListsResponse extends \Google\Collection
{
  protected $collection_key = 'locationLists';
  protected $locationListsType = LocationList::class;
  protected $locationListsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLocationLists($locationLists)
  {
    $this->locationLists = $locationLists;
  }
  
  public function getLocationLists()
  {
    return $this->locationLists;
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


class_alias(ListLocationListsResponse::class, 'Google_Service_DisplayVideo_ListLocationListsResponse');
