<?php


namespace Google\Service\GamesManagement;

class EventsResetMultipleForAllRequest extends \Google\Collection
{
  protected $collection_key = 'event_ids';
  protected $internal_gapi_mappings = [
        "eventIds" => "event_ids",
  ];
  
  public $eventIds;
  
  public $kind;

  
  public function setEventIds($eventIds)
  {
    $this->eventIds = $eventIds;
  }
  
  public function getEventIds()
  {
    return $this->eventIds;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(EventsResetMultipleForAllRequest::class, 'Google_Service_GamesManagement_EventsResetMultipleForAllRequest');
