<?php


namespace Google\Service\AdSensePlatform;

class Event extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_LOG_IN_VIA_PLATFORM = 'LOG_IN_VIA_PLATFORM';
  
  public const EVENT_TYPE_SIGN_UP_VIA_PLATFORM = 'SIGN_UP_VIA_PLATFORM';
  protected $eventInfoType = EventInfo::class;
  protected $eventInfoDataType = '';
  
  public $eventTime;
  
  public $eventType;

  
  public function setEventInfo(EventInfo $eventInfo)
  {
    $this->eventInfo = $eventInfo;
  }
  
  public function getEventInfo()
  {
    return $this->eventInfo;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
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


class_alias(Event::class, 'Google_Service_AdSensePlatform_Event');
