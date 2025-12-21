<?php


namespace Google\Service\NetAppFiles;

class BackupConfig extends \Google\Collection
{
  protected $collection_key = 'backupPolicies';
  
  public $backupChainBytes;
  
  public $backupPolicies;
  
  public $backupVault;
  
  public $scheduledBackupEnabled;

  
  public function setBackupChainBytes($backupChainBytes)
  {
    $this->backupChainBytes = $backupChainBytes;
  }
  
  public function getBackupChainBytes()
  {
    return $this->backupChainBytes;
  }
  
  public function setBackupPolicies($backupPolicies)
  {
    $this->backupPolicies = $backupPolicies;
  }
  
  public function getBackupPolicies()
  {
    return $this->backupPolicies;
  }
  
  public function setBackupVault($backupVault)
  {
    $this->backupVault = $backupVault;
  }
  
  public function getBackupVault()
  {
    return $this->backupVault;
  }
  
  public function setScheduledBackupEnabled($scheduledBackupEnabled)
  {
    $this->scheduledBackupEnabled = $scheduledBackupEnabled;
  }
  
  public function getScheduledBackupEnabled()
  {
    return $this->scheduledBackupEnabled;
  }
}


class_alias(BackupConfig::class, 'Google_Service_NetAppFiles_BackupConfig');
