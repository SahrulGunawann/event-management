<?php


namespace Google\Service\Classroom;

class StateHistory extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATED = 'CREATED';
  
  public const STATE_TURNED_IN = 'TURNED_IN';
  
  public const STATE_RETURNED = 'RETURNED';
  
  public const STATE_RECLAIMED_BY_STUDENT = 'RECLAIMED_BY_STUDENT';
  
  public const STATE_STUDENT_EDITED_AFTER_TURN_IN = 'STUDENT_EDITED_AFTER_TURN_IN';
  
  public $actorUserId;
  
  public $state;
  
  public $stateTimestamp;

  
  public function setActorUserId($actorUserId)
  {
    $this->actorUserId = $actorUserId;
  }
  
  public function getActorUserId()
  {
    return $this->actorUserId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateTimestamp($stateTimestamp)
  {
    $this->stateTimestamp = $stateTimestamp;
  }
  
  public function getStateTimestamp()
  {
    return $this->stateTimestamp;
  }
}


class_alias(StateHistory::class, 'Google_Service_Classroom_StateHistory');
