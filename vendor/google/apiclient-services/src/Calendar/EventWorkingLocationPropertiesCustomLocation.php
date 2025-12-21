<?php


namespace Google\Service\Calendar;

class EventWorkingLocationPropertiesCustomLocation extends \Google\Model
{
  
  public $label;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(EventWorkingLocationPropertiesCustomLocation::class, 'Google_Service_Calendar_EventWorkingLocationPropertiesCustomLocation');
