<?php


namespace Google\Service\SQLAdmin;

class BackupReencryptionConfig extends \Google\Model
{
  
  public const BACKUP_TYPE_BACKUP_TYPE_UNSPECIFIED = 'BACKUP_TYPE_UNSPECIFIED';
  
  public const BACKUP_TYPE_AUTOMATED = 'AUTOMATED';
  
  public const BACKUP_TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public $backupLimit;
  
  public $backupType;

  
  public function setBackupLimit($backupLimit)
  {
    $this->backupLimit = $backupLimit;
  }
  
  public function getBackupLimit()
  {
    return $this->backupLimit;
  }
  
  public function setBackupType($backupType)
  {
    $this->backupType = $backupType;
  }
  
  public function getBackupType()
  {
    return $this->backupType;
  }
}


class_alias(BackupReencryptionConfig::class, 'Google_Service_SQLAdmin_BackupReencryptionConfig');
