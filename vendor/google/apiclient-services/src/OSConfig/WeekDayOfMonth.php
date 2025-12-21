<?php


namespace Google\Service\OSConfig;

class WeekDayOfMonth extends \Google\Model
{
  
  public $dayOfWeek;
  
  public $dayOffset;
  
  public $weekOrdinal;

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setDayOffset($dayOffset)
  {
    $this->dayOffset = $dayOffset;
  }
  
  public function getDayOffset()
  {
    return $this->dayOffset;
  }
  
  public function setWeekOrdinal($weekOrdinal)
  {
    $this->weekOrdinal = $weekOrdinal;
  }
  
  public function getWeekOrdinal()
  {
    return $this->weekOrdinal;
  }
}


class_alias(WeekDayOfMonth::class, 'Google_Service_OSConfig_WeekDayOfMonth');
