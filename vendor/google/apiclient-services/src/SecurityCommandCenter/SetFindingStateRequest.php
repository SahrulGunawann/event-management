<?php


namespace Google\Service\SecurityCommandCenter;

class SetFindingStateRequest extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public $startTime;
  
  public $state;

  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(SetFindingStateRequest::class, 'Google_Service_SecurityCommandCenter_SetFindingStateRequest');
