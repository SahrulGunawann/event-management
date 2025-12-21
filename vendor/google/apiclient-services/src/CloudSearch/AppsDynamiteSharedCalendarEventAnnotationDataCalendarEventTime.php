<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCalendarEventAnnotationDataCalendarEventTime extends \Google\Model
{
  protected $allDayType = Date::class;
  protected $allDayDataType = '';
  
  public $timed;

  
  public function setAllDay(Date $allDay)
  {
    $this->allDay = $allDay;
  }
  
  public function getAllDay()
  {
    return $this->allDay;
  }
  
  public function setTimed($timed)
  {
    $this->timed = $timed;
  }
  
  public function getTimed()
  {
    return $this->timed;
  }
}


class_alias(AppsDynamiteSharedCalendarEventAnnotationDataCalendarEventTime::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCalendarEventAnnotationDataCalendarEventTime');
