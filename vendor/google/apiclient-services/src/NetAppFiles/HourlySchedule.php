<?php


namespace Google\Service\NetAppFiles;

class HourlySchedule extends \Google\Model
{
  
  public $minute;
  
  public $snapshotsToKeep;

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


class_alias(HourlySchedule::class, 'Google_Service_NetAppFiles_HourlySchedule');
