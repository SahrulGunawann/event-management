<?php


namespace Google\Service\BackupforGKE;

class RetentionPolicyDetails extends \Google\Model
{
  
  public $backupDeleteLockDays;
  
  public $backupRetainDays;

  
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
}


class_alias(RetentionPolicyDetails::class, 'Google_Service_BackupforGKE_RetentionPolicyDetails');
