<?php


namespace Google\Service\Storagetransfer;

class Schedule extends \Google\Model
{
  protected $endTimeOfDayType = TimeOfDay::class;
  protected $endTimeOfDayDataType = '';
  
  public $repeatInterval;
  protected $scheduleEndDateType = Date::class;
  protected $scheduleEndDateDataType = '';
  protected $scheduleStartDateType = Date::class;
  protected $scheduleStartDateDataType = '';
  protected $startTimeOfDayType = TimeOfDay::class;
  protected $startTimeOfDayDataType = '';

  
  public function setEndTimeOfDay(TimeOfDay $endTimeOfDay)
  {
    $this->endTimeOfDay = $endTimeOfDay;
  }
  
  public function getEndTimeOfDay()
  {
    return $this->endTimeOfDay;
  }
  
  public function setRepeatInterval($repeatInterval)
  {
    $this->repeatInterval = $repeatInterval;
  }
  
  public function getRepeatInterval()
  {
    return $this->repeatInterval;
  }
  
  public function setScheduleEndDate(Date $scheduleEndDate)
  {
    $this->scheduleEndDate = $scheduleEndDate;
  }
  
  public function getScheduleEndDate()
  {
    return $this->scheduleEndDate;
  }
  
  public function setScheduleStartDate(Date $scheduleStartDate)
  {
    $this->scheduleStartDate = $scheduleStartDate;
  }
  
  public function getScheduleStartDate()
  {
    return $this->scheduleStartDate;
  }
  
  public function setStartTimeOfDay(TimeOfDay $startTimeOfDay)
  {
    $this->startTimeOfDay = $startTimeOfDay;
  }
  
  public function getStartTimeOfDay()
  {
    return $this->startTimeOfDay;
  }
}


class_alias(Schedule::class, 'Google_Service_Storagetransfer_Schedule');
