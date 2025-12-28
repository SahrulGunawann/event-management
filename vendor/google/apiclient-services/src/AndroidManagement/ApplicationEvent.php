<?php


namespace Google\Service\AndroidManagement;

class ApplicationEvent extends \Google\Model
{
  
  public const EVENT_TYPE_APPLICATION_EVENT_TYPE_UNSPECIFIED = 'APPLICATION_EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_INSTALLED = 'INSTALLED';
  
  public const EVENT_TYPE_CHANGED = 'CHANGED';
  
  public const EVENT_TYPE_DATA_CLEARED = 'DATA_CLEARED';
  
  public const EVENT_TYPE_REMOVED = 'REMOVED';
  
  public const EVENT_TYPE_REPLACED = 'REPLACED';
  
  public const EVENT_TYPE_RESTARTED = 'RESTARTED';
  
  public const EVENT_TYPE_PINNED = 'PINNED';
  
  public const EVENT_TYPE_UNPINNED = 'UNPINNED';
  
  public $createTime;
  
  public $eventType;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
}


class_alias(ApplicationEvent::class, 'Google_Service_AndroidManagement_ApplicationEvent');
