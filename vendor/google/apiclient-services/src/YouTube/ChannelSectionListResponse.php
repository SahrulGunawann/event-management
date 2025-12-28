<?php


namespace Google\Service\YouTube;

class ChannelSectionListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $etag;
  
  public $eventId;
  protected $itemsType = ChannelSection::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $visitorId;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setVisitorId($visitorId)
  {
    $this->visitorId = $visitorId;
  }
  
  public function getVisitorId()
  {
    return $this->visitorId;
  }
}


class_alias(ChannelSectionListResponse::class, 'Google_Service_YouTube_ChannelSectionListResponse');
