<?php


namespace Google\Service\CloudAlloyDBAdmin;

class BackupDrEnabledWindow extends \Google\Model
{
  
  public $automatedBackupPreviouslyEnabled;
  
  public $backupPlanAssociation;
  
  public $continuousBackupPreviousRecoveryWindowDays;
  
  public $continuousBackupPreviouslyEnabled;
  
  public $continuousBackupPreviouslyEnabledTime;
  
  public $dataSource;
  
  public $disabledTime;
  
  public $enabledTime;
  
  public $logRetentionPeriod;

  
  public function setAutomatedBackupPreviouslyEnabled($automatedBackupPreviouslyEnabled)
  {
    $this->automatedBackupPreviouslyEnabled = $automatedBackupPreviouslyEnabled;
  }
  
  public function getAutomatedBackupPreviouslyEnabled()
  {
    return $this->automatedBackupPreviouslyEnabled;
  }
  
  public function setBackupPlanAssociation($backupPlanAssociation)
  {
    $this->backupPlanAssociation = $backupPlanAssociation;
  }
  
  public function getBackupPlanAssociation()
  {
    return $this->backupPlanAssociation;
  }
  
  public function setContinuousBackupPreviousRecoveryWindowDays($continuousBackupPreviousRecoveryWindowDays)
  {
    $this->continuousBackupPreviousRecoveryWindowDays = $continuousBackupPreviousRecoveryWindowDays;
  }
  
  public function getContinuousBackupPreviousRecoveryWindowDays()
  {
    return $this->continuousBackupPreviousRecoveryWindowDays;
  }
  
  public function setContinuousBackupPreviouslyEnabled($continuousBackupPreviouslyEnabled)
  {
    $this->continuousBackupPreviouslyEnabled = $continuousBackupPreviouslyEnabled;
  }
  
  public function getContinuousBackupPreviouslyEnabled()
  {
    return $this->continuousBackupPreviouslyEnabled;
  }
  
  public function setContinuousBackupPreviouslyEnabledTime($continuousBackupPreviouslyEnabledTime)
  {
    $this->continuousBackupPreviouslyEnabledTime = $continuousBackupPreviouslyEnabledTime;
  }
  
  public function getContinuousBackupPreviouslyEnabledTime()
  {
    return $this->continuousBackupPreviouslyEnabledTime;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDisabledTime($disabledTime)
  {
    $this->disabledTime = $disabledTime;
  }
  
  public function getDisabledTime()
  {
    return $this->disabledTime;
  }
  
  public function setEnabledTime($enabledTime)
  {
    $this->enabledTime = $enabledTime;
  }
  
  public function getEnabledTime()
  {
    return $this->enabledTime;
  }
  
  public function setLogRetentionPeriod($logRetentionPeriod)
  {
    $this->logRetentionPeriod = $logRetentionPeriod;
  }
  
  public function getLogRetentionPeriod()
  {
    return $this->logRetentionPeriod;
  }
}


class_alias(BackupDrEnabledWindow::class, 'Google_Service_CloudAlloyDBAdmin_BackupDrEnabledWindow');
