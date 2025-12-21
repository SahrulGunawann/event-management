<?php


namespace Google\Service\SaaSServiceManagement;

class UnitCondition extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_STATUS_UNKNOWN = 'STATUS_UNKNOWN';
  
  public const STATUS_STATUS_TRUE = 'STATUS_TRUE';
  
  public const STATUS_STATUS_FALSE = 'STATUS_FALSE';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_READY = 'TYPE_READY';
  
  public const TYPE_TYPE_UPDATING = 'TYPE_UPDATING';
  
  public const TYPE_TYPE_PROVISIONED = 'TYPE_PROVISIONED';
  
  public const TYPE_TYPE_OPERATION_ERROR = 'TYPE_OPERATION_ERROR';
  
  public $lastTransitionTime;
  
  public $message;
  
  public $reason;
  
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


class_alias(UnitCondition::class, 'Google_Service_SaaSServiceManagement_UnitCondition');
