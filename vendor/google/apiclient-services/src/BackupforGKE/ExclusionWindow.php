<?php


namespace Google\Service\BackupforGKE;

class ExclusionWindow extends \Google\Model
{
  
  public $daily;
  protected $daysOfWeekType = DayOfWeekList::class;
  protected $daysOfWeekDataType = '';
  
  public $duration;
  protected $singleOccurrenceDateType = Date::class;
  protected $singleOccurrenceDateDataType = '';
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setDaily($daily)
  {
    $this->daily = $daily;
  }
  
  public function getDaily()
  {
    return $this->daily;
  }
  
  public function setDaysOfWeek(DayOfWeekList $daysOfWeek)
  {
    $this->daysOfWeek = $daysOfWeek;
  }
  
  public function getDaysOfWeek()
  {
    return $this->daysOfWeek;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setSingleOccurrenceDate(Date $singleOccurrenceDate)
  {
    $this->singleOccurrenceDate = $singleOccurrenceDate;
  }
  
  public function getSingleOccurrenceDate()
  {
    return $this->singleOccurrenceDate;
  }
  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(ExclusionWindow::class, 'Google_Service_BackupforGKE_ExclusionWindow');
