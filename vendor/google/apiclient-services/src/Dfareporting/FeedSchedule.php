<?php


namespace Google\Service\Dfareporting;

class FeedSchedule extends \Google\Model
{
  
  public $repeatValue;
  
  public $scheduleEnabled;
  
  public $startHour;
  
  public $startMinute;
  
  public $timeZone;

  
  public function setRepeatValue($repeatValue)
  {
    $this->repeatValue = $repeatValue;
  }
  
  public function getRepeatValue()
  {
    return $this->repeatValue;
  }
  
  public function setScheduleEnabled($scheduleEnabled)
  {
    $this->scheduleEnabled = $scheduleEnabled;
  }
  
  public function getScheduleEnabled()
  {
    return $this->scheduleEnabled;
  }
  
  public function setStartHour($startHour)
  {
    $this->startHour = $startHour;
  }
  
  public function getStartHour()
  {
    return $this->startHour;
  }
  
  public function setStartMinute($startMinute)
  {
    $this->startMinute = $startMinute;
  }
  
  public function getStartMinute()
  {
    return $this->startMinute;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(FeedSchedule::class, 'Google_Service_Dfareporting_FeedSchedule');
