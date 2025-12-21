<?php


namespace Google\Service\BackupforGKE;

class RetentionPolicy extends \Google\Model
{
  
  public $backupDeleteLockDays;
  
  public $backupRetainDays;
  
  public $locked;

  
  public function setBackupDeleteLockDays($backupDeleteLockDays)
  {
    $this->backupDeleteLockDays = $backupDeleteLockDays;
  }
  
  public function getBackupDeleteLockDays()
  {
    return $this->backupDeleteLockDays;
  }
  
  public function setBackupRetainDays($backupRetainDays)
  {
    $this->backupRetainDays = $backupRetainDays;
  }
  
  public function getBackupRetainDays()
  {
    return $this->backupRetainDays;
  }
  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
}


class_alias(RetentionPolicy::class, 'Google_Service_BackupforGKE_RetentionPolicy');
