<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntryLinkEvent extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_ENTRY_LINK_CREATE = 'ENTRY_LINK_CREATE';
  
  public const EVENT_TYPE_ENTRY_LINK_DELETE = 'ENTRY_LINK_DELETE';
  
  public $eventType;
  
  public $message;
  
  public $resource;

  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudDataplexV1EntryLinkEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntryLinkEvent');
