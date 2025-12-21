<?php


namespace Google\Service\AndroidPublisher;

class CancellationEvent extends \Google\Model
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


class_alias(CancellationEvent::class, 'Google_Service_AndroidPublisher_CancellationEvent');
