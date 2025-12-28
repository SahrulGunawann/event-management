<?php


namespace Google\Service\OSConfig;

class WeeklySchedule extends \Google\Model
{
  
  public $dayOfWeek;

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
}


class_alias(WeeklySchedule::class, 'Google_Service_OSConfig_WeeklySchedule');
