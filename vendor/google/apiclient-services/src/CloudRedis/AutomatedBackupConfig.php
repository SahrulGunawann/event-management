<?php


namespace Google\Service\CloudRedis;

class AutomatedBackupConfig extends \Google\Model
{
  
  public const AUTOMATED_BACKUP_MODE_AUTOMATED_BACKUP_MODE_UNSPECIFIED = 'AUTOMATED_BACKUP_MODE_UNSPECIFIED';
  
  public const AUTOMATED_BACKUP_MODE_DISABLED = 'DISABLED';
  
  public const AUTOMATED_BACKUP_MODE_ENABLED = 'ENABLED';
  
  public $automatedBackupMode;
  protected $fixedFrequencyScheduleType = FixedFrequencySchedule::class;
  protected $fixedFrequencyScheduleDataType = '';
  
  public $retention;

  
  public function setAutomatedBackupMode($automatedBackupMode)
  {
    $this->automatedBackupMode = $automatedBackupMode;
  }
  
  public function getAutomatedBackupMode()
  {
    return $this->automatedBackupMode;
  }
  
  public function setFixedFrequencySchedule(FixedFrequencySchedule $fixedFrequencySchedule)
  {
    $this->fixedFrequencySchedule = $fixedFrequencySchedule;
  }
  
  public function getFixedFrequencySchedule()
  {
    return $this->fixedFrequencySchedule;
  }
  
  public function setRetention($retention)
  {
    $this->retention = $retention;
  }
  
  public function getRetention()
  {
    return $this->retention;
  }
}


class_alias(AutomatedBackupConfig::class, 'Google_Service_CloudRedis_AutomatedBackupConfig');
