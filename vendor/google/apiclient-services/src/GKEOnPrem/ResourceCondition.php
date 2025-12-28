<?php


namespace Google\Service\GKEOnPrem;

class ResourceCondition extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_TRUE = 'STATE_TRUE';
  
  public const STATE_STATE_FALSE = 'STATE_FALSE';
  
  public const STATE_STATE_UNKNOWN = 'STATE_UNKNOWN';
  
  public $lastTransitionTime;
  
  public $message;
  
  public $reason;
  
  public $state;
  
  public $type;

  
  public function setLastTransitionTime($lastTransitionTime)
  {
    $this->lastTransitionTime = $lastTransitionTime;
  }
  
  public function getLastTransitionTime()
  {
    return $this->lastTransitionTime;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ResourceCondition::class, 'Google_Service_GKEOnPrem_ResourceCondition');
