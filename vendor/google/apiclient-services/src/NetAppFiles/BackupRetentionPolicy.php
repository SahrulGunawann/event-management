<?php


namespace Google\Service\NetAppFiles;

class BackupRetentionPolicy extends \Google\Model
{
  
  public $backupMinimumEnforcedRetentionDays;
  
  public $dailyBackupImmutable;
  
  public $manualBackupImmutable;
  
  public $monthlyBackupImmutable;
  
  public $weeklyBackupImmutable;

  
  public function setBackupMinimumEnforcedRetentionDays($backupMinimumEnforcedRetentionDays)
  {
    $this->backupMinimumEnforcedRetentionDays = $backupMinimumEnforcedRetentionDays;
  }
  
  public function getBackupMinimumEnforcedRetentionDays()
  {
    return $this->backupMinimumEnforcedRetentionDays;
  }
  
  public function setDailyBackupImmutable($dailyBackupImmutable)
  {
    $this->dailyBackupImmutable = $dailyBackupImmutable;
  }
  
  public function getDailyBackupImmutable()
  {
    return $this->dailyBackupImmutable;
  }
  
  public function setManualBackupImmutable($manualBackupImmutable)
  {
    $this->manualBackupImmutable = $manualBackupImmutable;
  }
  
  public function getManualBackupImmutable()
  {
    return $this->manualBackupImmutable;
  }
  
  public function setMonthlyBackupImmutable($monthlyBackupImmutable)
  {
    $this->monthlyBackupImmutable = $monthlyBackupImmutable;
  }
  
  public function getMonthlyBackupImmutable()
  {
    return $this->monthlyBackupImmutable;
  }
  
  public function setWeeklyBackupImmutable($weeklyBackupImmutable)
  {
    $this->weeklyBackupImmutable = $weeklyBackupImmutable;
  }
  
  public function getWeeklyBackupImmutable()
  {
    return $this->weeklyBackupImmutable;
  }
}


class_alias(BackupRetentionPolicy::class, 'Google_Service_NetAppFiles_BackupRetentionPolicy');
