<?php


namespace Google\Service\VMMigrationService;

class MigratingVm extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_FIRST_SYNC = 'FIRST_SYNC';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CUTTING_OVER = 'CUTTING_OVER';
  
  public const STATE_CUTOVER = 'CUTOVER';
  
  public const STATE_FINAL_SYNC = 'FINAL_SYNC';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_FINALIZING = 'FINALIZING';
  
  public const STATE_FINALIZED = 'FINALIZED';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const STATE_FINALIZED_EXPIRED = 'FINALIZED_EXPIRED';
  protected $collection_key = 'recentCutoverJobs';
  protected $awsSourceVmDetailsType = AwsSourceVmDetails::class;
  protected $awsSourceVmDetailsDataType = '';
  protected $azureSourceVmDetailsType = AzureSourceVmDetails::class;
  protected $azureSourceVmDetailsDataType = '';
  protected $computeEngineDisksTargetDefaultsType = ComputeEngineDisksTargetDefaults::class;
  protected $computeEngineDisksTargetDefaultsDataType = '';
  protected $computeEngineTargetDefaultsType = ComputeEngineTargetDefaults::class;
  protected $computeEngineTargetDefaultsDataType = '';
  
  public $createTime;
  protected $currentSyncInfoType = ReplicationCycle::class;
  protected $currentSyncInfoDataType = '';
  protected $cutoverForecastType = CutoverForecast::class;
  protected $cutoverForecastDataType = '';
  
  public $description;
  
  public $displayName;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $expirationType = Expiration::class;
  protected $expirationDataType = '';
  
  public $group;
  
  public $labels;
  protected $lastReplicationCycleType = ReplicationCycle::class;
  protected $lastReplicationCycleDataType = '';
  protected $lastSyncType = ReplicationSync::class;
  protected $lastSyncDataType = '';
  
  public $name;
  protected $policyType = SchedulePolicy::class;
  protected $policyDataType = '';
  protected $recentCloneJobsType = CloneJob::class;
  protected $recentCloneJobsDataType = 'array';
  protected $recentCutoverJobsType = CutoverJob::class;
  protected $recentCutoverJobsDataType = 'array';
  
  public $sourceVmId;
  
  public $state;
  
  public $stateTime;
  
  public $updateTime;
  protected $vmwareSourceVmDetailsType = VmwareSourceVmDetails::class;
  protected $vmwareSourceVmDetailsDataType = '';

  
  public function setAwsSourceVmDetails(AwsSourceVmDetails $awsSourceVmDetails)
  {
    $this->awsSourceVmDetails = $awsSourceVmDetails;
  }
  
  public function getAwsSourceVmDetails()
  {
    return $this->awsSourceVmDetails;
  }
  
  public function setAzureSourceVmDetails(AzureSourceVmDetails $azureSourceVmDetails)
  {
    $this->azureSourceVmDetails = $azureSourceVmDetails;
  }
  
  public function getAzureSourceVmDetails()
  {
    return $this->azureSourceVmDetails;
  }
  
  public function setComputeEngineDisksTargetDefaults(ComputeEngineDisksTargetDefaults $computeEngineDisksTargetDefaults)
  {
    $this->computeEngineDisksTargetDefaults = $computeEngineDisksTargetDefaults;
  }
  
  public function getComputeEngineDisksTargetDefaults()
  {
    return $this->computeEngineDisksTargetDefaults;
  }
  
  public function setComputeEngineTargetDefaults(ComputeEngineTargetDefaults $computeEngineTargetDefaults)
  {
    $this->computeEngineTargetDefaults = $computeEngineTargetDefaults;
  }
  
  public function getComputeEngineTargetDefaults()
  {
    return $this->computeEngineTargetDefaults;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCurrentSyncInfo(ReplicationCycle $currentSyncInfo)
  {
    $this->currentSyncInfo = $currentSyncInfo;
  }
  
  public function getCurrentSyncInfo()
  {
    return $this->currentSyncInfo;
  }
  
  public function setCutoverForecast(CutoverForecast $cutoverForecast)
  {
    $this->cutoverForecast = $cutoverForecast;
  }
  
  public function getCutoverForecast()
  {
    return $this->cutoverForecast;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExpiration(Expiration $expiration)
  {
    $this->expiration = $expiration;
  }
  
  public function getExpiration()
  {
    return $this->expiration;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastReplicationCycle(ReplicationCycle $lastReplicationCycle)
  {
    $this->lastReplicationCycle = $lastReplicationCycle;
  }
  
  public function getLastReplicationCycle()
  {
    return $this->lastReplicationCycle;
  }
  
  public function setLastSync(ReplicationSync $lastSync)
  {
    $this->lastSync = $lastSync;
  }
  
  public function getLastSync()
  {
    return $this->lastSync;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicy(SchedulePolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setRecentCloneJobs($recentCloneJobs)
  {
    $this->recentCloneJobs = $recentCloneJobs;
  }
  
  public function getRecentCloneJobs()
  {
    return $this->recentCloneJobs;
  }
  
  public function setRecentCutoverJobs($recentCutoverJobs)
  {
    $this->recentCutoverJobs = $recentCutoverJobs;
  }
  
  public function getRecentCutoverJobs()
  {
    return $this->recentCutoverJobs;
  }
  
  public function setSourceVmId($sourceVmId)
  {
    $this->sourceVmId = $sourceVmId;
  }
  
  public function getSourceVmId()
  {
    return $this->sourceVmId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateTime($stateTime)
  {
    $this->stateTime = $stateTime;
  }
  
  public function getStateTime()
  {
    return $this->stateTime;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVmwareSourceVmDetails(VmwareSourceVmDetails $vmwareSourceVmDetails)
  {
    $this->vmwareSourceVmDetails = $vmwareSourceVmDetails;
  }
  
  public function getVmwareSourceVmDetails()
  {
    return $this->vmwareSourceVmDetails;
  }
}


class_alias(MigratingVm::class, 'Google_Service_VMMigrationService_MigratingVm');
