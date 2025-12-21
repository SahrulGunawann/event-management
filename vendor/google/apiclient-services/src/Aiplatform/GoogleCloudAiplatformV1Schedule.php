<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Schedule extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public $allowQueueing;
  
  public $catchUp;
  protected $createNotebookExecutionJobRequestType = GoogleCloudAiplatformV1CreateNotebookExecutionJobRequest::class;
  protected $createNotebookExecutionJobRequestDataType = '';
  protected $createPipelineJobRequestType = GoogleCloudAiplatformV1CreatePipelineJobRequest::class;
  protected $createPipelineJobRequestDataType = '';
  
  public $createTime;
  
  public $cron;
  
  public $displayName;
  
  public $endTime;
  
  public $lastPauseTime;
  
  public $lastResumeTime;
  protected $lastScheduledRunResponseType = GoogleCloudAiplatformV1ScheduleRunResponse::class;
  protected $lastScheduledRunResponseDataType = '';
  
  public $maxConcurrentRunCount;
  
  public $maxRunCount;
  
  public $name;
  
  public $nextRunTime;
  
  public $startTime;
  
  public $startedRunCount;
  
  public $state;
  
  public $updateTime;

  
  public function setAllowQueueing($allowQueueing)
  {
    $this->allowQueueing = $allowQueueing;
  }
  
  public function getAllowQueueing()
  {
    return $this->allowQueueing;
  }
  
  public function setCatchUp($catchUp)
  {
    $this->catchUp = $catchUp;
  }
  
  public function getCatchUp()
  {
    return $this->catchUp;
  }
  
  public function setCreateNotebookExecutionJobRequest(GoogleCloudAiplatformV1CreateNotebookExecutionJobRequest $createNotebookExecutionJobRequest)
  {
    $this->createNotebookExecutionJobRequest = $createNotebookExecutionJobRequest;
  }
  
  public function getCreateNotebookExecutionJobRequest()
  {
    return $this->createNotebookExecutionJobRequest;
  }
  
  public function setCreatePipelineJobRequest(GoogleCloudAiplatformV1CreatePipelineJobRequest $createPipelineJobRequest)
  {
    $this->createPipelineJobRequest = $createPipelineJobRequest;
  }
  
  public function getCreatePipelineJobRequest()
  {
    return $this->createPipelineJobRequest;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCron($cron)
  {
    $this->cron = $cron;
  }
  
  public function getCron()
  {
    return $this->cron;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLastPauseTime($lastPauseTime)
  {
    $this->lastPauseTime = $lastPauseTime;
  }
  
  public function getLastPauseTime()
  {
    return $this->lastPauseTime;
  }
  
  public function setLastResumeTime($lastResumeTime)
  {
    $this->lastResumeTime = $lastResumeTime;
  }
  
  public function getLastResumeTime()
  {
    return $this->lastResumeTime;
  }
  
  public function setLastScheduledRunResponse(GoogleCloudAiplatformV1ScheduleRunResponse $lastScheduledRunResponse)
  {
    $this->lastScheduledRunResponse = $lastScheduledRunResponse;
  }
  
  public function getLastScheduledRunResponse()
  {
    return $this->lastScheduledRunResponse;
  }
  
  public function setMaxConcurrentRunCount($maxConcurrentRunCount)
  {
    $this->maxConcurrentRunCount = $maxConcurrentRunCount;
  }
  
  public function getMaxConcurrentRunCount()
  {
    return $this->maxConcurrentRunCount;
  }
  
  public function setMaxRunCount($maxRunCount)
  {
    $this->maxRunCount = $maxRunCount;
  }
  
  public function getMaxRunCount()
  {
    return $this->maxRunCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNextRunTime($nextRunTime)
  {
    $this->nextRunTime = $nextRunTime;
  }
  
  public function getNextRunTime()
  {
    return $this->nextRunTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStartedRunCount($startedRunCount)
  {
    $this->startedRunCount = $startedRunCount;
  }
  
  public function getStartedRunCount()
  {
    return $this->startedRunCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudAiplatformV1Schedule::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Schedule');
