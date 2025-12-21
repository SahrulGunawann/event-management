<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1Pipeline extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_RESUMING = 'STATE_RESUMING';
  
  public const STATE_STATE_ACTIVE = 'STATE_ACTIVE';
  
  public const STATE_STATE_STOPPING = 'STATE_STOPPING';
  
  public const STATE_STATE_ARCHIVED = 'STATE_ARCHIVED';
  
  public const STATE_STATE_PAUSED = 'STATE_PAUSED';
  
  public const TYPE_PIPELINE_TYPE_UNSPECIFIED = 'PIPELINE_TYPE_UNSPECIFIED';
  
  public const TYPE_PIPELINE_TYPE_BATCH = 'PIPELINE_TYPE_BATCH';
  
  public const TYPE_PIPELINE_TYPE_STREAMING = 'PIPELINE_TYPE_STREAMING';
  
  public $createTime;
  
  public $displayName;
  
  public $jobCount;
  
  public $lastUpdateTime;
  
  public $name;
  
  public $pipelineSources;
  protected $scheduleInfoType = GoogleCloudDatapipelinesV1ScheduleSpec::class;
  protected $scheduleInfoDataType = '';
  
  public $schedulerServiceAccountEmail;
  
  public $state;
  
  public $type;
  protected $workloadType = GoogleCloudDatapipelinesV1Workload::class;
  protected $workloadDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setJobCount($jobCount)
  {
    $this->jobCount = $jobCount;
  }
  
  public function getJobCount()
  {
    return $this->jobCount;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPipelineSources($pipelineSources)
  {
    $this->pipelineSources = $pipelineSources;
  }
  
  public function getPipelineSources()
  {
    return $this->pipelineSources;
  }
  
  public function setScheduleInfo(GoogleCloudDatapipelinesV1ScheduleSpec $scheduleInfo)
  {
    $this->scheduleInfo = $scheduleInfo;
  }
  
  public function getScheduleInfo()
  {
    return $this->scheduleInfo;
  }
  
  public function setSchedulerServiceAccountEmail($schedulerServiceAccountEmail)
  {
    $this->schedulerServiceAccountEmail = $schedulerServiceAccountEmail;
  }
  
  public function getSchedulerServiceAccountEmail()
  {
    return $this->schedulerServiceAccountEmail;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWorkload(GoogleCloudDatapipelinesV1Workload $workload)
  {
    $this->workload = $workload;
  }
  
  public function getWorkload()
  {
    return $this->workload;
  }
}


class_alias(GoogleCloudDatapipelinesV1Pipeline::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1Pipeline');
