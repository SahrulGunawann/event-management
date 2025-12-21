<?php


namespace Google\Service\Testing;

class SessionStateEvent extends \Google\Model
{
  
  public const SESSION_STATE_SESSION_STATE_UNSPECIFIED = 'SESSION_STATE_UNSPECIFIED';
  
  public const SESSION_STATE_REQUESTED = 'REQUESTED';
  
  public const SESSION_STATE_PENDING = 'PENDING';
  
  public const SESSION_STATE_ACTIVE = 'ACTIVE';
  
  public const SESSION_STATE_EXPIRED = 'EXPIRED';
  
  public const SESSION_STATE_FINISHED = 'FINISHED';
  
  public const SESSION_STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const SESSION_STATE_ERROR = 'ERROR';
  
  public $eventTime;
  
  public $sessionState;
  
  public $stateMessage;

  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setSessionState($sessionState)
  {
    $this->sessionState = $sessionState;
  }
  
  public function getSessionState()
  {
    return $this->sessionState;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
}


class_alias(SessionStateEvent::class, 'Google_Service_Testing_SessionStateEvent');
