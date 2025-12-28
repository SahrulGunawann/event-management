<?php


namespace Google\Service\CloudComposer;

class RecoveryConfig extends \Google\Model
{
  protected $scheduledSnapshotsConfigType = ScheduledSnapshotsConfig::class;
  protected $scheduledSnapshotsConfigDataType = '';

  
  public function setScheduledSnapshotsConfig(ScheduledSnapshotsConfig $scheduledSnapshotsConfig)
  {
    $this->scheduledSnapshotsConfig = $scheduledSnapshotsConfig;
  }
  
  public function getScheduledSnapshotsConfig()
  {
    return $this->scheduledSnapshotsConfig;
  }
}


class_alias(RecoveryConfig::class, 'Google_Service_CloudComposer_RecoveryConfig');
