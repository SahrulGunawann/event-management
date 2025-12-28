<?php


namespace Google\Service\CloudRedis;

class BackupConfiguration extends \Google\Model
{
  
  public $automatedBackupEnabled;
  protected $backupRetentionSettingsType = RetentionSettings::class;
  protected $backupRetentionSettingsDataType = '';
  
  public $pointInTimeRecoveryEnabled;

  
  public function setAutomatedBackupEnabled($automatedBackupEnabled)
  {
    $this->automatedBackupEnabled = $automatedBackupEnabled;
  }
  
  public function getAutomatedBackupEnabled()
  {
    return $this->automatedBackupEnabled;
  }
  
  public function setBackupRetentionSettings(RetentionSettings $backupRetentionSettings)
  {
    $this->backupRetentionSettings = $backupRetentionSettings;
  }
  
  public function getBackupRetentionSettings()
  {
    return $this->backupRetentionSettings;
  }
  
  public function setPointInTimeRecoveryEnabled($pointInTimeRecoveryEnabled)
  {
    $this->pointInTimeRecoveryEnabled = $pointInTimeRecoveryEnabled;
  }
  
  public function getPointInTimeRecoveryEnabled()
  {
    return $this->pointInTimeRecoveryEnabled;
  }
}


class_alias(BackupConfiguration::class, 'Google_Service_CloudRedis_BackupConfiguration');
