<?php


namespace Google\Service\Dfareporting;

class EventTagsListResponse extends \Google\Collection
{
  protected $collection_key = 'eventTags';
  protected $eventTagsType = EventTag::class;
  protected $eventTagsDataType = 'array';
  
  public $kind;

  
  public function setEventTags($eventTags)
  {
    $this->eventTags = $eventTags;
  }
  
  public function getEventTags()
  {
    return $this->eventTags;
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


class_alias(EventTagsListResponse::class, 'Google_Service_Dfareporting_EventTagsListResponse');
