<?php


namespace Google\Service\HangoutsChat;

class SearchSpacesResponse extends \Google\Collection
{
  protected $collection_key = 'spaces';
  
  public $nextPageToken;
  protected $spacesType = Space::class;
  protected $spacesDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSpaces($spaces)
  {
    $this->spaces = $spaces;
  }
  
  public function getSpaces()
  {
    return $this->spaces;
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


class_alias(SearchSpacesResponse::class, 'Google_Service_HangoutsChat_SearchSpacesResponse');
