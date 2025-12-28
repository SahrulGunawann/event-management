<?php


namespace Google\Service\Eventarc;

class Provider extends \Google\Collection
{
  protected $collection_key = 'eventTypes';
  
  public $displayName;
  protected $eventTypesType = EventType::class;
  protected $eventTypesDataType = 'array';
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEventTypes($eventTypes)
  {
    $this->eventTypes = $eventTypes;
  }
  
  public function getEventTypes()
  {
    return $this->eventTypes;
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


class_alias(Provider::class, 'Google_Service_Eventarc_Provider');
