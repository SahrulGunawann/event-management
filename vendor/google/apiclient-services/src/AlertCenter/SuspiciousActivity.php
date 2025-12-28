<?php


namespace Google\Service\AlertCenter;

class SuspiciousActivity extends \Google\Collection
{
  protected $collection_key = 'events';
  
  public $email;
  protected $eventsType = SuspiciousActivitySecurityDetail::class;
  protected $eventsDataType = 'array';

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
}


class_alias(SuspiciousActivity::class, 'Google_Service_AlertCenter_SuspiciousActivity');
