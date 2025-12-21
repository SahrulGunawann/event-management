<?php


namespace Google\Service\BackupforGKE;

class BackupPlan extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CLUSTER_PENDING = 'CLUSTER_PENDING';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DEACTIVATED = 'DEACTIVATED';
  
  public const STATE_DELETING = 'DELETING';
  
  public $backupChannel;
  protected $backupConfigType = BackupConfig::class;
  protected $backupConfigDataType = '';
  protected $backupScheduleType = Schedule::class;
  protected $backupScheduleDataType = '';
  
  public $cluster;
  
  public $createTime;
  
  public $deactivated;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $lastSuccessfulBackupTime;
  
  public $name;
  
  public $protectedPodCount;
  protected $retentionPolicyType = RetentionPolicy::class;
  protected $retentionPolicyDataType = '';
  
  public $rpoRiskLevel;
  
  public $rpoRiskReason;
  
  public $state;
  
  public $stateReason;
  
  public $uid;
  
  public $updateTime;

  
  public function setBackupChannel($backupChannel)
  {
    $this->backupChannel = $backupChannel;
  }
  
  public function getBackupChannel()
  {
    return $this->backupChannel;
  }
  
  public function setBackupConfig(BackupConfig $backupConfig)
  {
    $this->backupConfig = $backupConfig;
  }
  
  public function getBackupConfig()
  {
    return $this->backupConfig;
  }
  
  public function setBackupSchedule(Schedule $backupSchedule)
  {
    $this->backupSchedule = $backupSchedule;
  }
  
  public function getBackupSchedule()
  {
    return $this->backupSchedule;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeactivated($deactivated)
  {
    $this->deactivated = $deactivated;
  }
  
  public function getDeactivated()
  {
    return $this->deactivated;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastSuccessfulBackupTime($lastSuccessfulBackupTime)
  {
    $this->lastSuccessfulBackupTime = $lastSuccessfulBackupTime;
  }
  
  public function getLastSuccessfulBackupTime()
  {
    return $this->lastSuccessfulBackupTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProtectedPodCount($protectedPodCount)
  {
    $this->protectedPodCount = $protectedPodCount;
  }
  
  public function getProtectedPodCount()
  {
    return $this->protectedPodCount;
  }
  
  public function setRetentionPolicy(RetentionPolicy $retentionPolicy)
  {
    $this->retentionPolicy = $retentionPolicy;
  }
  
  public function getRetentionPolicy()
  {
    return $this->retentionPolicy;
  }
  
  public function setRpoRiskLevel($rpoRiskLevel)
  {
    $this->rpoRiskLevel = $rpoRiskLevel;
  }
  
  public function getRpoRiskLevel()
  {
    return $this->rpoRiskLevel;
  }
  
  public function setRpoRiskReason($rpoRiskReason)
  {
    $this->rpoRiskReason = $rpoRiskReason;
  }
  
  public function getRpoRiskReason()
  {
    return $this->rpoRiskReason;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateReason($stateReason)
  {
    $this->stateReason = $stateReason;
  }
  
  public function getStateReason()
  {
    return $this->stateReason;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(BackupPlan::class, 'Google_Service_BackupforGKE_BackupPlan');
