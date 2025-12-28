<?php


namespace Google\Service\Dataproc;

class StageData extends \Google\Collection
{
  public const STATUS_STAGE_STATUS_UNSPECIFIED = 'STAGE_STATUS_UNSPECIFIED';
  public const STATUS_STAGE_STATUS_ACTIVE = 'STAGE_STATUS_ACTIVE';
  public const STATUS_STAGE_STATUS_COMPLETE = 'STAGE_STATUS_COMPLETE';
  public const STATUS_STAGE_STATUS_FAILED = 'STAGE_STATUS_FAILED';
  public const STATUS_STAGE_STATUS_PENDING = 'STAGE_STATUS_PENDING';
  public const STATUS_STAGE_STATUS_SKIPPED = 'STAGE_STATUS_SKIPPED';
  protected $collection_key = 'rddIds';
  protected $accumulatorUpdatesType = AccumulableInfo::class;
  protected $accumulatorUpdatesDataType = 'array';
  
  public $completionTime;
  
  public $description;
  
  public $details;
  protected $executorMetricsDistributionsType = ExecutorMetricsDistributions::class;
  protected $executorMetricsDistributionsDataType = '';
  protected $executorSummaryType = ExecutorStageSummary::class;
  protected $executorSummaryDataType = 'map';
  
  public $failureReason;
  
  public $firstTaskLaunchedTime;
  
  public $isShufflePushEnabled;
  
  public $jobIds;
  
  public $killedTasksSummary;
  
  public $locality;
  
  public $name;
  
  public $numActiveTasks;
  
  public $numCompleteTasks;
  
  public $numCompletedIndices;
  
  public $numFailedTasks;
  
  public $numKilledTasks;
  
  public $numTasks;
  
  public $parentStageIds;
  protected $peakExecutorMetricsType = ExecutorMetrics::class;
  protected $peakExecutorMetricsDataType = '';
  
  public $rddIds;
  
  public $resourceProfileId;
  
  public $schedulingPool;
  
  public $shuffleMergersCount;
  protected $speculationSummaryType = SpeculationStageSummary::class;
  protected $speculationSummaryDataType = '';
  
  public $stageAttemptId;
  
  public $stageId;
  protected $stageMetricsType = StageMetrics::class;
  protected $stageMetricsDataType = '';
  
  public $status;
  
  public $submissionTime;
  protected $taskQuantileMetricsType = TaskQuantileMetrics::class;
  protected $taskQuantileMetricsDataType = '';
  protected $tasksType = TaskData::class;
  protected $tasksDataType = 'map';

  
  public function setAccumulatorUpdates($accumulatorUpdates)
  {
    $this->accumulatorUpdates = $accumulatorUpdates;
  }
  
  public function getAccumulatorUpdates()
  {
    return $this->accumulatorUpdates;
  }
  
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
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setExecutorMetricsDistributions(ExecutorMetricsDistributions $executorMetricsDistributions)
  {
    $this->executorMetricsDistributions = $executorMetricsDistributions;
  }
  
  public function getExecutorMetricsDistributions()
  {
    return $this->executorMetricsDistributions;
  }
  
  public function setExecutorSummary($executorSummary)
  {
    $this->executorSummary = $executorSummary;
  }
  
  public function getExecutorSummary()
  {
    return $this->executorSummary;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setFirstTaskLaunchedTime($firstTaskLaunchedTime)
  {
    $this->firstTaskLaunchedTime = $firstTaskLaunchedTime;
  }
  
  public function getFirstTaskLaunchedTime()
  {
    return $this->firstTaskLaunchedTime;
  }
  
  public function setIsShufflePushEnabled($isShufflePushEnabled)
  {
    $this->isShufflePushEnabled = $isShufflePushEnabled;
  }
  
  public function getIsShufflePushEnabled()
  {
    return $this->isShufflePushEnabled;
  }
  
  public function setJobIds($jobIds)
  {
    $this->jobIds = $jobIds;
  }
  
  public function getJobIds()
  {
    return $this->jobIds;
  }
  
  public function setKilledTasksSummary($killedTasksSummary)
  {
    $this->killedTasksSummary = $killedTasksSummary;
  }
  
  public function getKilledTasksSummary()
  {
    return $this->killedTasksSummary;
  }
  
  public function setLocality($locality)
  {
    $this->locality = $locality;
  }
  
  public function getLocality()
  {
    return $this->locality;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumActiveTasks($numActiveTasks)
  {
    $this->numActiveTasks = $numActiveTasks;
  }
  
  public function getNumActiveTasks()
  {
    return $this->numActiveTasks;
  }
  
  public function setNumCompleteTasks($numCompleteTasks)
  {
    $this->numCompleteTasks = $numCompleteTasks;
  }
  
  public function getNumCompleteTasks()
  {
    return $this->numCompleteTasks;
  }
  
  public function setNumCompletedIndices($numCompletedIndices)
  {
    $this->numCompletedIndices = $numCompletedIndices;
  }
  
  public function getNumCompletedIndices()
  {
    return $this->numCompletedIndices;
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
  
  public function setNumTasks($numTasks)
  {
    $this->numTasks = $numTasks;
  }
  
  public function getNumTasks()
  {
    return $this->numTasks;
  }
  
  public function setParentStageIds($parentStageIds)
  {
    $this->parentStageIds = $parentStageIds;
  }
  
  public function getParentStageIds()
  {
    return $this->parentStageIds;
  }
  
  public function setPeakExecutorMetrics(ExecutorMetrics $peakExecutorMetrics)
  {
    $this->peakExecutorMetrics = $peakExecutorMetrics;
  }
  
  public function getPeakExecutorMetrics()
  {
    return $this->peakExecutorMetrics;
  }
  
  public function setRddIds($rddIds)
  {
    $this->rddIds = $rddIds;
  }
  
  public function getRddIds()
  {
    return $this->rddIds;
  }
  
  public function setResourceProfileId($resourceProfileId)
  {
    $this->resourceProfileId = $resourceProfileId;
  }
  
  public function getResourceProfileId()
  {
    return $this->resourceProfileId;
  }
  
  public function setSchedulingPool($schedulingPool)
  {
    $this->schedulingPool = $schedulingPool;
  }
  
  public function getSchedulingPool()
  {
    return $this->schedulingPool;
  }
  
  public function setShuffleMergersCount($shuffleMergersCount)
  {
    $this->shuffleMergersCount = $shuffleMergersCount;
  }
  
  public function getShuffleMergersCount()
  {
    return $this->shuffleMergersCount;
  }
  
  public function setSpeculationSummary(SpeculationStageSummary $speculationSummary)
  {
    $this->speculationSummary = $speculationSummary;
  }
  
  public function getSpeculationSummary()
  {
    return $this->speculationSummary;
  }
  
  public function setStageAttemptId($stageAttemptId)
  {
    $this->stageAttemptId = $stageAttemptId;
  }
  
  public function getStageAttemptId()
  {
    return $this->stageAttemptId;
  }
  
  public function setStageId($stageId)
  {
    $this->stageId = $stageId;
  }
  
  public function getStageId()
  {
    return $this->stageId;
  }
  
  public function setStageMetrics(StageMetrics $stageMetrics)
  {
    $this->stageMetrics = $stageMetrics;
  }
  
  public function getStageMetrics()
  {
    return $this->stageMetrics;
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
  
  public function setTaskQuantileMetrics(TaskQuantileMetrics $taskQuantileMetrics)
  {
    $this->taskQuantileMetrics = $taskQuantileMetrics;
  }
  
  public function getTaskQuantileMetrics()
  {
    return $this->taskQuantileMetrics;
  }
  
  public function setTasks($tasks)
  {
    $this->tasks = $tasks;
  }
  
  public function getTasks()
  {
    return $this->tasks;
  }
}


class_alias(StageData::class, 'Google_Service_Dataproc_StageData');
