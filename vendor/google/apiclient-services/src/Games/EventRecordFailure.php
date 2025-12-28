<?php


namespace Google\Service\Games;

class EventRecordFailure extends \Google\Model
{
  
  public const FAILURE_CAUSE_NOT_FOUND = 'NOT_FOUND';
  
  public const FAILURE_CAUSE_INVALID_UPDATE_VALUE = 'INVALID_UPDATE_VALUE';
  
  public $eventId;
  
  public $failureCause;
  
  public $kind;

  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setFailureCause($failureCause)
  {
    $this->failureCause = $failureCause;
  }
  
  public function getFailureCause()
  {
    return $this->failureCause;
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


class_alias(EventRecordFailure::class, 'Google_Service_Games_EventRecordFailure');
