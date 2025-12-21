<?php


namespace Google\Service\Forms;

class Watch extends \Google\Model
{
  
  public const ERROR_TYPE_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const ERROR_TYPE_PROJECT_NOT_AUTHORIZED = 'PROJECT_NOT_AUTHORIZED';
  
  public const ERROR_TYPE_NO_USER_ACCESS = 'NO_USER_ACCESS';
  
  public const ERROR_TYPE_OTHER_ERRORS = 'OTHER_ERRORS';
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_SCHEMA = 'SCHEMA';
  
  public const EVENT_TYPE_RESPONSES = 'RESPONSES';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public $createTime;
  
  public $errorType;
  
  public $eventType;
  
  public $expireTime;
  
  public $id;
  
  public $state;
  protected $targetType = WatchTarget::class;
  protected $targetDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTarget(WatchTarget $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(Watch::class, 'Google_Service_Forms_Watch');
