<?php


namespace Google\Service\HangoutsChat;

class ListSpaceEventsResponse extends \Google\Collection
{
  protected $collection_key = 'spaceEvents';
  
  public $nextPageToken;
  protected $spaceEventsType = SpaceEvent::class;
  protected $spaceEventsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSpaceEvents($spaceEvents)
  {
    $this->spaceEvents = $spaceEvents;
  }
  
  public function getSpaceEvents()
  {
    return $this->spaceEvents;
  }
}


class_alias(ListSpaceEventsResponse::class, 'Google_Service_HangoutsChat_ListSpaceEventsResponse');
