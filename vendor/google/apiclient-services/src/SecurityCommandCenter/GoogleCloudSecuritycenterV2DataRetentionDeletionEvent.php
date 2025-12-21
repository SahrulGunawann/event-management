<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2DataRetentionDeletionEvent extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_EVENT_TYPE_MAX_TTL_EXCEEDED = 'EVENT_TYPE_MAX_TTL_EXCEEDED';
  
  public const EVENT_TYPE_EVENT_TYPE_MAX_TTL_FROM_CREATION = 'EVENT_TYPE_MAX_TTL_FROM_CREATION';
  
  public const EVENT_TYPE_EVENT_TYPE_MAX_TTL_FROM_LAST_MODIFICATION = 'EVENT_TYPE_MAX_TTL_FROM_LAST_MODIFICATION';
  
  public $dataObjectCount;
  
  public $eventDetectionTime;
  
  public $eventType;
  
  public $maxRetentionAllowed;

  
  public function setDataObjectCount($dataObjectCount)
  {
    $this->dataObjectCount = $dataObjectCount;
  }
  
  public function getDataObjectCount()
  {
    return $this->dataObjectCount;
  }
  
  public function setEventDetectionTime($eventDetectionTime)
  {
    $this->eventDetectionTime = $eventDetectionTime;
  }
  
  public function getEventDetectionTime()
  {
    return $this->eventDetectionTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setMaxRetentionAllowed($maxRetentionAllowed)
  {
    $this->maxRetentionAllowed = $maxRetentionAllowed;
  }
  
  public function getMaxRetentionAllowed()
  {
    return $this->maxRetentionAllowed;
  }
}


class_alias(GoogleCloudSecuritycenterV2DataRetentionDeletionEvent::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2DataRetentionDeletionEvent');
