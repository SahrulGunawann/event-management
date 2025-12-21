<?php


namespace Google\Service\Appengine;

class ResourceEvent extends \Google\Model
{
  
  public $eventId;
  
  public $name;
  protected $stateType = ContainerState::class;
  protected $stateDataType = '';

  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState(ContainerState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ResourceEvent::class, 'Google_Service_Appengine_ResourceEvent');
