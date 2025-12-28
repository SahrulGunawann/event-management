<?php


namespace Google\Service\AndroidManagement;

class BackupServiceToggledEvent extends \Google\Model
{
  
  public const BACKUP_SERVICE_STATE_BACKUP_SERVICE_STATE_UNSPECIFIED = 'BACKUP_SERVICE_STATE_UNSPECIFIED';
  
  public const BACKUP_SERVICE_STATE_BACKUP_SERVICE_DISABLED = 'BACKUP_SERVICE_DISABLED';
  
  public const BACKUP_SERVICE_STATE_BACKUP_SERVICE_ENABLED = 'BACKUP_SERVICE_ENABLED';
  
  public $adminPackageName;
  
  public $adminUserId;
  
  public $backupServiceState;

  
  public function setAdminPackageName($adminPackageName)
  {
    $this->adminPackageName = $adminPackageName;
  }
  
  public function getAdminPackageName()
  {
    return $this->adminPackageName;
  }
  
  public function setAdminUserId($adminUserId)
  {
    $this->adminUserId = $adminUserId;
  }
  
  public function getAdminUserId()
  {
    return $this->adminUserId;
  }
  
  public function setBackupServiceState($backupServiceState)
  {
    $this->backupServiceState = $backupServiceState;
  }
  
  public function getBackupServiceState()
  {
    return $this->backupServiceState;
  }
}


class_alias(BackupServiceToggledEvent::class, 'Google_Service_AndroidManagement_BackupServiceToggledEvent');
