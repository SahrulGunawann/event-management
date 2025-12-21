<?php


namespace Google\Service\NetAppFiles;

class BackupPolicy extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $assignedVolumeCount;
  
  public $createTime;
  
  public $dailyBackupLimit;
  
  public $description;
  
  public $enabled;
  
  public $labels;
  
  public $monthlyBackupLimit;
  
  public $name;
  
  public $state;
  
  public $weeklyBackupLimit;

  
  public function setAssignedVolumeCount($assignedVolumeCount)
  {
    $this->assignedVolumeCount = $assignedVolumeCount;
  }
  
  public function getAssignedVolumeCount()
  {
    return $this->assignedVolumeCount;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDailyBackupLimit($dailyBackupLimit)
  {
    $this->dailyBackupLimit = $dailyBackupLimit;
  }
  
  public function getDailyBackupLimit()
  {
    return $this->dailyBackupLimit;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMonthlyBackupLimit($monthlyBackupLimit)
  {
    $this->monthlyBackupLimit = $monthlyBackupLimit;
  }
  
  public function getMonthlyBackupLimit()
  {
    return $this->monthlyBackupLimit;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setWeeklyBackupLimit($weeklyBackupLimit)
  {
    $this->weeklyBackupLimit = $weeklyBackupLimit;
  }
  
  public function getWeeklyBackupLimit()
  {
    return $this->weeklyBackupLimit;
  }
}


class_alias(BackupPolicy::class, 'Google_Service_NetAppFiles_BackupPolicy');
