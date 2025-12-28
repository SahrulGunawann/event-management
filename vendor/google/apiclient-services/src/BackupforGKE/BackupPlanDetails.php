<?php


namespace Google\Service\BackupforGKE;

class BackupPlanDetails extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CLUSTER_PENDING = 'CLUSTER_PENDING';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DEACTIVATED = 'DEACTIVATED';
  
  public const STATE_DELETING = 'DELETING';
  protected $backupConfigDetailsType = BackupConfigDetails::class;
  protected $backupConfigDetailsDataType = '';
  
  public $lastSuccessfulBackup;
  
  public $lastSuccessfulBackupTime;
  
  public $nextScheduledBackupTime;
  
  public $protectedPodCount;
  protected $retentionPolicyDetailsType = RetentionPolicyDetails::class;
  protected $retentionPolicyDetailsDataType = '';
  
  public $rpoRiskLevel;
  
  public $state;

  
  public function setBackupConfigDetails(BackupConfigDetails $backupConfigDetails)
  {
    $this->backupConfigDetails = $backupConfigDetails;
  }
  
  public function getBackupConfigDetails()
  {
    return $this->backupConfigDetails;
  }
  
  public function setLastSuccessfulBackup($lastSuccessfulBackup)
  {
    $this->lastSuccessfulBackup = $lastSuccessfulBackup;
  }
  
  public function getLastSuccessfulBackup()
  {
    return $this->lastSuccessfulBackup;
  }
  
  public function setLastSuccessfulBackupTime($lastSuccessfulBackupTime)
  {
    $this->lastSuccessfulBackupTime = $lastSuccessfulBackupTime;
  }
  
  public function getLastSuccessfulBackupTime()
  {
    return $this->lastSuccessfulBackupTime;
  }
  
  public function setNextScheduledBackupTime($nextScheduledBackupTime)
  {
    $this->nextScheduledBackupTime = $nextScheduledBackupTime;
  }
  
  public function getNextScheduledBackupTime()
  {
    return $this->nextScheduledBackupTime;
  }
  
  public function setProtectedPodCount($protectedPodCount)
  {
    $this->protectedPodCount = $protectedPodCount;
  }
  
  public function getProtectedPodCount()
  {
    return $this->protectedPodCount;
  }
  
  public function setRetentionPolicyDetails(RetentionPolicyDetails $retentionPolicyDetails)
  {
    $this->retentionPolicyDetails = $retentionPolicyDetails;
  }
  
  public function getRetentionPolicyDetails()
  {
    return $this->retentionPolicyDetails;
  }
  
  public function setRpoRiskLevel($rpoRiskLevel)
  {
    $this->rpoRiskLevel = $rpoRiskLevel;
  }
  
  public function getRpoRiskLevel()
  {
    return $this->rpoRiskLevel;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(BackupPlanDetails::class, 'Google_Service_BackupforGKE_BackupPlanDetails');
