<?php


namespace Google\Service\Analytics;

class GoalEventDetails extends \Google\Collection
{
  protected $collection_key = 'eventConditions';
  protected $eventConditionsType = GoalEventDetailsEventConditions::class;
  protected $eventConditionsDataType = 'array';
  
  public $useEventValue;

  
  public function setEventConditions($eventConditions)
  {
    $this->eventConditions = $eventConditions;
  }
  
  public function getEventConditions()
  {
    return $this->eventConditions;
  }
  
  public function setUseEventValue($useEventValue)
  {
    $this->useEventValue = $useEventValue;
  }
  
  public function getUseEventValue()
  {
    return $this->useEventValue;
  }
}


class_alias(GoalEventDetails::class, 'Google_Service_Analytics_GoalEventDetails');
