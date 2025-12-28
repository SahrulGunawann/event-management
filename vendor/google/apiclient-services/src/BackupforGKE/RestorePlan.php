<?php


namespace Google\Service\BackupforGKE;

class RestorePlan extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CLUSTER_PENDING = 'CLUSTER_PENDING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public $backupPlan;
  
  public $cluster;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $restoreChannel;
  protected $restoreConfigType = RestoreConfig::class;
  protected $restoreConfigDataType = '';
  
  public $state;
  
  public $stateReason;
  
  public $uid;
  
  public $updateTime;

  
  public function setBackupPlan($backupPlan)
  {
    $this->backupPlan = $backupPlan;
  }
  
  public function getBackupPlan()
  {
    return $this->backupPlan;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestoreChannel($restoreChannel)
  {
    $this->restoreChannel = $restoreChannel;
  }
  
  public function getRestoreChannel()
  {
    return $this->restoreChannel;
  }
  
  public function setRestoreConfig(RestoreConfig $restoreConfig)
  {
    $this->restoreConfig = $restoreConfig;
  }
  
  public function getRestoreConfig()
  {
    return $this->restoreConfig;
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


class_alias(RestorePlan::class, 'Google_Service_BackupforGKE_RestorePlan');
