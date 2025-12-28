<?php


namespace Google\Service\Calendar;

class Colors extends \Google\Model
{
  protected $calendarType = ColorDefinition::class;
  protected $calendarDataType = 'map';
  protected $eventType = ColorDefinition::class;
  protected $eventDataType = 'map';
  
  public $kind;
  
  public $updated;

  
  public function setCalendar($calendar)
  {
    $this->calendar = $calendar;
  }
  
  public function getCalendar()
  {
    return $this->calendar;
  }
  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
}


class_alias(Colors::class, 'Google_Service_Calendar_Colors');
