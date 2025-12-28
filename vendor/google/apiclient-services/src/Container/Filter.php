<?php


namespace Google\Service\Container;

class Filter extends \Google\Collection
{
  protected $collection_key = 'eventType';
  
  public $eventType;

  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
}


class_alias(Filter::class, 'Google_Service_Container_Filter');
