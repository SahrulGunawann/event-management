<?php


namespace Google\Service\Dataproc;

class JobData extends \Google\Collection
{
  public const STATUS_JOB_EXECUTION_STATUS_UNSPECIFIED = 'JOB_EXECUTION_STATUS_UNSPECIFIED';
  public const STATUS_JOB_EXECUTION_STATUS_RUNNING = 'JOB_EXECUTION_STATUS_RUNNING';
  public const STATUS_JOB_EXECUTION_STATUS_SUCCEEDED = 'JOB_EXECUTION_STATUS_SUCCEEDED';
  public const STATUS_JOB_EXECUTION_STATUS_FAILED = 'JOB_EXECUTION_STATUS_FAILED';
  public const STATUS_JOB_EXECUTION_STATUS_UNKNOWN = 'JOB_EXECUTION_STATUS_UNKNOWN';
  protected $collection_key = 'stageIds';
  
  public $completionTime;
  
  public $description;
  
  public $jobGroup;
  
  public $jobId;
  
  public $killTasksSummary;
  
  public $name;
  
  public $numActiveStages;
  
  public $numActiveTasks;
  
  public $numCompletedIndices;
  
  public $numCompletedStages;
  
  public $numCompletedTasks;
  
  public $numFailedStages;
  
  public $numFailedTasks;
  
  public $numKilledTasks;
  
  public $numSkippedStages;
  
  public $numSkippedTasks;
  
  public $numTasks;
  
  public $skippedStages;
  
  public $sqlExecutionId;
  
  public $stageIds;
  
  public $status;
  
  public $submissionTime;

  
  public function setCompletionTime($completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setJobGroup($jobGroup)
  {
    $this->jobGroup = $jobGroup;
  }
  
  public function getJobGroup()
  {
    return $this->jobGroup;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setKillTasksSummary($killTasksSummary)
  {
    $this->killTasksSummary = $killTasksSummary;
  }
  
  public function getKillTasksSummary()
  {
    return $this->killTasksSummary;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumActiveStages($numActiveStages)
  {
    $this->numActiveStages = $numActiveStages;
  }
  
  public function getNumActiveStages()
  {
    return $this->numActiveStages;
  }
  
  public function setNumActiveTasks($numActiveTasks)
  {
    $this->numActiveTasks = $numActiveTasks;
  }
  
  public function getNumActiveTasks()
  {
    return $this->numActiveTasks;
  }
  
  public function setNumCompletedIndices($numCompletedIndices)
  {
    $this->numCompletedIndices = $numCompletedIndices;
  }
  
  public function getNumCompletedIndices()
  {
    return $this->numCompletedIndices;
  }
  
  public function setNumCompletedStages($numCompletedStages)
  {
    $this->numCompletedStages = $numCompletedStages;
  }
  
  public function getNumCompletedStages()
  {
    return $this->numCompletedStages;
  }
  
  public function setNumCompletedTasks($numCompletedTasks)
  {
    $this->numCompletedTasks = $numCompletedTasks;
  }
  
  public function getNumCompletedTasks()
  {
    return $this->numCompletedTasks;
  }
  
  public function setNumFailedStages($numFailedStages)
  {
    $this->numFailedStages = $numFailedStages;
  }
  
  public function getNumFailedStages()
  {
    return $this->numFailedStages;
  }
  
  public function setNumFailedTasks($numFailedTasks)
  {
    $this->numFailedTasks = $numFailedTasks;
  }
  
  public function getNumFailedTasks()
  {
    return $this->numFailedTasks;
  }
  
  public function setNumKilledTasks($numKilledTasks)
  {
    $this->numKilledTasks = $numKilledTasks;
  }
  
  public function getNumKilledTasks()
  {
    return $this->numKilledTasks;
  }
  
  public function setNumSkippedStages($numSkippedStages)
  {
    $this->numSkippedStages = $numSkippedStages;
  }
  
  public function getNumSkippedStages()
  {
    return $this->numSkippedStages;
  }
  
  public function setNumSkippedTasks($numSkippedTasks)
  {
    $this->numSkippedTasks = $numSkippedTasks;
  }
  
  public function getNumSkippedTasks()
  {
    return $this->numSkippedTasks;
  }
  
  public function setNumTasks($numTasks)
  {
    $this->numTasks = $numTasks;
  }
  
  public function getNumTasks()
  {
    return $this->numTasks;
  }
  
  public function setSkippedStages($skippedStages)
  {
    $this->skippedStages = $skippedStages;
  }
  
  public function getSkippedStages()
  {
    return $this->skippedStages;
  }
  
  public function setSqlExecutionId($sqlExecutionId)
  {
    $this->sqlExecutionId = $sqlExecutionId;
  }
  
  public function getSqlExecutionId()
  {
    return $this->sqlExecutionId;
  }
  
  public function setStageIds($stageIds)
  {
    $this->stageIds = $stageIds;
  }
  
  public function getStageIds()
  {
    return $this->stageIds;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubmissionTime($submissionTime)
  {
    $this->submissionTime = $submissionTime;
  }
  
  public function getSubmissionTime()
  {
    return $this->submissionTime;
  }
}


class_alias(JobData::class, 'Google_Service_Dataproc_JobData');
