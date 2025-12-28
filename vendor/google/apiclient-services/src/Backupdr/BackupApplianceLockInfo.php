<?php


namespace Google\Service\Backupdr;

class BackupApplianceLockInfo extends \Google\Model
{
  
  public $backupApplianceId;
  
  public $backupApplianceName;
  
  public $backupImage;
  
  public $jobName;
  
  public $lockReason;
  
  public $slaId;

  
  public function setBackupApplianceId($backupApplianceId)
  {
    $this->backupApplianceId = $backupApplianceId;
  }
  
  public function getBackupApplianceId()
  {
    return $this->backupApplianceId;
  }
  
  public function setBackupApplianceName($backupApplianceName)
  {
    $this->backupApplianceName = $backupApplianceName;
  }
  
  public function getBackupApplianceName()
  {
    return $this->backupApplianceName;
  }
  
  public function setBackupImage($backupImage)
  {
    $this->backupImage = $backupImage;
  }
  
  public function getBackupImage()
  {
    return $this->backupImage;
  }
  
  public function setJobName($jobName)
  {
    $this->jobName = $jobName;
  }
  
  public function getJobName()
  {
    return $this->jobName;
  }
  
  public function setLockReason($lockReason)
  {
    $this->lockReason = $lockReason;
  }
  
  public function getLockReason()
  {
    return $this->lockReason;
  }
  
  public function setSlaId($slaId)
  {
    $this->slaId = $slaId;
  }
  
  public function getSlaId()
  {
    return $this->slaId;
  }
}


class_alias(BackupApplianceLockInfo::class, 'Google_Service_Backupdr_BackupApplianceLockInfo');
