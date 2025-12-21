<?php


namespace Google\Service\BackupforGKE;

class Restore extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_VALIDATING = 'VALIDATING';
  protected $collection_key = 'volumeDataRestorePolicyOverrides';
  
  public $backup;
  
  public $cluster;
  
  public $completeTime;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  
  public $labels;
  
  public $name;
  
  public $resourcesExcludedCount;
  
  public $resourcesFailedCount;
  
  public $resourcesRestoredCount;
  protected $restoreConfigType = RestoreConfig::class;
  protected $restoreConfigDataType = '';
  
  public $state;
  
  public $stateReason;
  protected $troubleshootingInfoType = TroubleshootingInfo::class;
  protected $troubleshootingInfoDataType = '';
  
  public $uid;
  
  public $updateTime;
  protected $volumeDataRestorePolicyOverridesType = VolumeDataRestorePolicyOverride::class;
  protected $volumeDataRestorePolicyOverridesDataType = 'array';
  
  public $volumesRestoredCount;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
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
  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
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
  
  public function setResourcesExcludedCount($resourcesExcludedCount)
  {
    $this->resourcesExcludedCount = $resourcesExcludedCount;
  }
  
  public function getResourcesExcludedCount()
  {
    return $this->resourcesExcludedCount;
  }
  
  public function setResourcesFailedCount($resourcesFailedCount)
  {
    $this->resourcesFailedCount = $resourcesFailedCount;
  }
  
  public function getResourcesFailedCount()
  {
    return $this->resourcesFailedCount;
  }
  
  public function setResourcesRestoredCount($resourcesRestoredCount)
  {
    $this->resourcesRestoredCount = $resourcesRestoredCount;
  }
  
  public function getResourcesRestoredCount()
  {
    return $this->resourcesRestoredCount;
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
  
  public function setTroubleshootingInfo(TroubleshootingInfo $troubleshootingInfo)
  {
    $this->troubleshootingInfo = $troubleshootingInfo;
  }
  
  public function getTroubleshootingInfo()
  {
    return $this->troubleshootingInfo;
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
  
  public function setVolumeDataRestorePolicyOverrides($volumeDataRestorePolicyOverrides)
  {
    $this->volumeDataRestorePolicyOverrides = $volumeDataRestorePolicyOverrides;
  }
  
  public function getVolumeDataRestorePolicyOverrides()
  {
    return $this->volumeDataRestorePolicyOverrides;
  }
  
  public function setVolumesRestoredCount($volumesRestoredCount)
  {
    $this->volumesRestoredCount = $volumesRestoredCount;
  }
  
  public function getVolumesRestoredCount()
  {
    return $this->volumesRestoredCount;
  }
}


class_alias(Restore::class, 'Google_Service_BackupforGKE_Restore');
