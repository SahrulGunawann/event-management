<?php


namespace Google\Service\PubsubLite;

class TimeTarget extends \Google\Model
{
  
  public $eventTime;
  
  public $publishTime;

  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setPublishTime($publishTime)
  {
    $this->publishTime = $publishTime;
  }
  
  public function getPublishTime()
  {
    return $this->publishTime;
  }
}


class_alias(TimeTarget::class, 'Google_Service_PubsubLite_TimeTarget');
