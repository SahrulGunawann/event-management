<?php


namespace Google\Service\CloudBuild;

class GoogleDevtoolsCloudbuildV2Condition extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_TRUE = 'TRUE';
  
  public const STATUS_FALSE = 'FALSE';
  
  public $lastTransitionTime;
  
  public $message;
  
  public $reason;
  
  public $severity;
  
  public $status;
  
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
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(GoogleDevtoolsCloudbuildV2Condition::class, 'Google_Service_CloudBuild_GoogleDevtoolsCloudbuildV2Condition');
