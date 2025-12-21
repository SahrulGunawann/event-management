<?php


namespace Google\Service\HangoutsChat;

class ListSpacesResponse extends \Google\Collection
{
  protected $collection_key = 'spaces';
  
  public $nextPageToken;
  protected $spacesType = Space::class;
  protected $spacesDataType = 'array';

  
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
}


class_alias(ListSpacesResponse::class, 'Google_Service_HangoutsChat_ListSpacesResponse');
