<?php


namespace Google\Service\DisplayVideo;

class ListCustomListsResponse extends \Google\Collection
{
  protected $collection_key = 'customLists';
  protected $customListsType = CustomList::class;
  protected $customListsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomLists($customLists)
  {
    $this->customLists = $customLists;
  }
  
  public function getCustomLists()
  {
    return $this->customLists;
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


class_alias(ListCustomListsResponse::class, 'Google_Service_DisplayVideo_ListCustomListsResponse');
