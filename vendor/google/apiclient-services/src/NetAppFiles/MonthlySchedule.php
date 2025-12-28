<?php


namespace Google\Service\NetAppFiles;

class MonthlySchedule extends \Google\Model
{
  
  public $daysOfMonth;
  
  public $hour;
  
  public $minute;
  
  public $snapshotsToKeep;

  
  public function setDaysOfMonth($daysOfMonth)
  {
    $this->daysOfMonth = $daysOfMonth;
  }
  
  public function getDaysOfMonth()
  {
    return $this->daysOfMonth;
  }
  public function setHour($hour)
  {
    $this->hour = $hour;
  }
  public function getHour()
  {
    return $this->hour;
  }
  public function setMinute($minute)
  {
    $this->minute = $minute;
  }
  public function getMinute()
  {
    return $this->minute;
  }
  public function setSnapshotsToKeep($snapshotsToKeep)
  {
    $this->snapshotsToKeep = $snapshotsToKeep;
  }
  public function getSnapshotsToKeep()
  {
    return $this->snapshotsToKeep;
  }
}


class_alias(MonthlySchedule::class, 'Google_Service_NetAppFiles_MonthlySchedule');
