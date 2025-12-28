<?php


namespace Google\Service\Storagetransfer;

class EventStream extends \Google\Model
{
  
  public $eventStreamExpirationTime;
  
  public $eventStreamStartTime;
  
  public $name;

  
  public function setEventStreamExpirationTime($eventStreamExpirationTime)
  {
    $this->eventStreamExpirationTime = $eventStreamExpirationTime;
  }
  
  public function getEventStreamExpirationTime()
  {
    return $this->eventStreamExpirationTime;
  }
  
  public function setEventStreamStartTime($eventStreamStartTime)
  {
    $this->eventStreamStartTime = $eventStreamStartTime;
  }
  
  public function getEventStreamStartTime()
  {
    return $this->eventStreamStartTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(EventStream::class, 'Google_Service_Storagetransfer_EventStream');
