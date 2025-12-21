<?php


namespace Google\Service\CloudTrace;

class TimeEvents extends \Google\Collection
{
  protected $collection_key = 'timeEvent';
  
  public $droppedAnnotationsCount;
  
  public $droppedMessageEventsCount;
  protected $timeEventType = TimeEvent::class;
  protected $timeEventDataType = 'array';

  
  public function setDroppedAnnotationsCount($droppedAnnotationsCount)
  {
    $this->droppedAnnotationsCount = $droppedAnnotationsCount;
  }
  
  public function getDroppedAnnotationsCount()
  {
    return $this->droppedAnnotationsCount;
  }
  
  public function setDroppedMessageEventsCount($droppedMessageEventsCount)
  {
    $this->droppedMessageEventsCount = $droppedMessageEventsCount;
  }
  
  public function getDroppedMessageEventsCount()
  {
    return $this->droppedMessageEventsCount;
  }
  
  public function setTimeEvent($timeEvent)
  {
    $this->timeEvent = $timeEvent;
  }
  
  public function getTimeEvent()
  {
    return $this->timeEvent;
  }
}


class_alias(TimeEvents::class, 'Google_Service_CloudTrace_TimeEvents');
