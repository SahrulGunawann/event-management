<?php


namespace Google\Service\Backupdr;

class BackupLock extends \Google\Model
{
  protected $backupApplianceLockInfoType = BackupApplianceLockInfo::class;
  protected $backupApplianceLockInfoDataType = '';
  
  public $lockUntilTime;
  protected $serviceLockInfoType = ServiceLockInfo::class;
  protected $serviceLockInfoDataType = '';

  
  public function setBackupApplianceLockInfo(BackupApplianceLockInfo $backupApplianceLockInfo)
  {
    $this->backupApplianceLockInfo = $backupApplianceLockInfo;
  }
  
  public function getBackupApplianceLockInfo()
  {
    return $this->backupApplianceLockInfo;
  }
  
  public function setLockUntilTime($lockUntilTime)
  {
    $this->lockUntilTime = $lockUntilTime;
  }
  
  public function getLockUntilTime()
  {
    return $this->lockUntilTime;
  }
  
  public function setServiceLockInfo(ServiceLockInfo $serviceLockInfo)
  {
    $this->serviceLockInfo = $serviceLockInfo;
  }
  
  public function getServiceLockInfo()
  {
    return $this->serviceLockInfo;
  }
}


class_alias(BackupLock::class, 'Google_Service_Backupdr_BackupLock');
