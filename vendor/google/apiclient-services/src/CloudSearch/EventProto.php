<?php


namespace Google\Service\CloudSearch;

class EventProto extends \Google\Model
{
  
  public $eventId;
  
  public $memberType;

  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setMemberType($memberType)
  {
    $this->memberType = $memberType;
  }
  
  public function getMemberType()
  {
    return $this->memberType;
  }
}


class_alias(EventProto::class, 'Google_Service_CloudSearch_EventProto');
