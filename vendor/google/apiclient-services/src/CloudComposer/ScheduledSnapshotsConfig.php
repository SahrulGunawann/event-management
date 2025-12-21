<?php


namespace Google\Service\CloudComposer;

class ScheduledSnapshotsConfig extends \Google\Model
{
  
  public $enabled;
  
  public $snapshotCreationSchedule;
  
  public $snapshotLocation;
  
  public $timeZone;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setSnapshotCreationSchedule($snapshotCreationSchedule)
  {
    $this->snapshotCreationSchedule = $snapshotCreationSchedule;
  }
  
  public function getSnapshotCreationSchedule()
  {
    return $this->snapshotCreationSchedule;
  }
  
  public function setSnapshotLocation($snapshotLocation)
  {
    $this->snapshotLocation = $snapshotLocation;
  }
  
  public function getSnapshotLocation()
  {
    return $this->snapshotLocation;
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


class_alias(ScheduledSnapshotsConfig::class, 'Google_Service_CloudComposer_ScheduledSnapshotsConfig');
