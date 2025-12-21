<?php


namespace Google\Service\NetAppFiles;

class DailySchedule extends \Google\Model
{
  
  public $hour;
  
  public $minute;
  
  public $snapshotsToKeep;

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


class_alias(DailySchedule::class, 'Google_Service_NetAppFiles_DailySchedule');
