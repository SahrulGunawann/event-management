<?php


namespace Google\Service\AndroidManagement;

class MemoryEvent extends \Google\Model
{
  
  public const EVENT_TYPE_MEMORY_EVENT_TYPE_UNSPECIFIED = 'MEMORY_EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_RAM_MEASURED = 'RAM_MEASURED';
  
  public const EVENT_TYPE_INTERNAL_STORAGE_MEASURED = 'INTERNAL_STORAGE_MEASURED';
  
  public const EVENT_TYPE_EXTERNAL_STORAGE_DETECTED = 'EXTERNAL_STORAGE_DETECTED';
  
  public const EVENT_TYPE_EXTERNAL_STORAGE_REMOVED = 'EXTERNAL_STORAGE_REMOVED';
  
  public const EVENT_TYPE_EXTERNAL_STORAGE_MEASURED = 'EXTERNAL_STORAGE_MEASURED';
  
  public $byteCount;
  
  public $createTime;
  
  public $eventType;

  
  public function setByteCount($byteCount)
  {
    $this->byteCount = $byteCount;
  }
  
  public function getByteCount()
  {
    return $this->byteCount;
  }
  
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


class_alias(MemoryEvent::class, 'Google_Service_AndroidManagement_MemoryEvent');
