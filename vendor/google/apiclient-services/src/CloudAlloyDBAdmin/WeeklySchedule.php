<?php


namespace Google\Service\CloudAlloyDBAdmin;

class WeeklySchedule extends \Google\Collection
{
  protected $collection_key = 'startTimes';
  
  public $daysOfWeek;
  protected $startTimesType = GoogleTypeTimeOfDay::class;
  protected $startTimesDataType = 'array';

  
  public function setDaysOfWeek($daysOfWeek)
  {
    $this->daysOfWeek = $daysOfWeek;
  }
  
  public function getDaysOfWeek()
  {
    return $this->daysOfWeek;
  }
  
  public function setStartTimes($startTimes)
  {
    $this->startTimes = $startTimes;
  }
  
  public function getStartTimes()
  {
    return $this->startTimes;
  }
}


class_alias(WeeklySchedule::class, 'Google_Service_CloudAlloyDBAdmin_WeeklySchedule');
