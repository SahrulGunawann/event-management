<?php


namespace Google\Service\AndroidPublisher;

class ProcessedEvent extends \Google\Model
{
  
  public $eventTime;

  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
}


class_alias(ProcessedEvent::class, 'Google_Service_AndroidPublisher_ProcessedEvent');
