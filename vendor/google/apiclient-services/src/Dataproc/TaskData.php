<?php


namespace Google\Service\Dataproc;

class TaskData extends \Google\Collection
{
  protected $collection_key = 'accumulatorUpdates';
  protected $accumulatorUpdatesType = AccumulableInfo::class;
  protected $accumulatorUpdatesDataType = 'array';
  
  public $attempt;
  
  public $durationMillis;
  
  public $errorMessage;
  
  public $executorId;
  
  public $executorLogs;
  
  public $gettingResultTimeMillis;
  
  public $hasMetrics;
  
  public $host;
  
  public $index;
  
  public $launchTime;
  
  public $partitionId;
  
  public $resultFetchStart;
  
  public $schedulerDelayMillis;
  
  public $speculative;
  
  public $stageAttemptId;
  
  public $stageId;
  
  public $status;
  
  public $taskId;
  
  public $taskLocality;
  protected $taskMetricsType = TaskMetrics::class;
  protected $taskMetricsDataType = '';

  
  public function setAccumulatorUpdates($accumulatorUpdates)
  {
    $this->accumulatorUpdates = $accumulatorUpdates;
  }
  
  public function getAccumulatorUpdates()
  {
    return $this->accumulatorUpdates;
  }
  
  public function setAttempt($attempt)
  {
    $this->attempt = $attempt;
  }
  
  public function getAttempt()
  {
    return $this->attempt;
  }
  
  public function setDurationMillis($durationMillis)
  {
    $this->durationMillis = $durationMillis;
  }
  
  public function getDurationMillis()
  {
    return $this->durationMillis;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setExecutorId($executorId)
  {
    $this->executorId = $executorId;
  }
  
  public function getExecutorId()
  {
    return $this->executorId;
  }
  
  public function setExecutorLogs($executorLogs)
  {
    $this->executorLogs = $executorLogs;
  }
  
  public function getExecutorLogs()
  {
    return $this->executorLogs;
  }
  
  public function setGettingResultTimeMillis($gettingResultTimeMillis)
  {
    $this->gettingResultTimeMillis = $gettingResultTimeMillis;
  }
  
  public function getGettingResultTimeMillis()
  {
    return $this->gettingResultTimeMillis;
  }
  
  public function setHasMetrics($hasMetrics)
  {
    $this->hasMetrics = $hasMetrics;
  }
  
  public function getHasMetrics()
  {
    return $this->hasMetrics;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setLaunchTime($launchTime)
  {
    $this->launchTime = $launchTime;
  }
  
  public function getLaunchTime()
  {
    return $this->launchTime;
  }
  
  public function setPartitionId($partitionId)
  {
    $this->partitionId = $partitionId;
  }
  
  public function getPartitionId()
  {
    return $this->partitionId;
  }
  
  public function setResultFetchStart($resultFetchStart)
  {
    $this->resultFetchStart = $resultFetchStart;
  }
  
  public function getResultFetchStart()
  {
    return $this->resultFetchStart;
  }
  
  public function setSchedulerDelayMillis($schedulerDelayMillis)
  {
    $this->schedulerDelayMillis = $schedulerDelayMillis;
  }
  
  public function getSchedulerDelayMillis()
  {
    return $this->schedulerDelayMillis;
  }
  
  public function setSpeculative($speculative)
  {
    $this->speculative = $speculative;
  }
  
  public function getSpeculative()
  {
    return $this->speculative;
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
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
  
  public function setTaskLocality($taskLocality)
  {
    $this->taskLocality = $taskLocality;
  }
  
  public function getTaskLocality()
  {
    return $this->taskLocality;
  }
  
  public function setTaskMetrics(TaskMetrics $taskMetrics)
  {
    $this->taskMetrics = $taskMetrics;
  }
  
  public function getTaskMetrics()
  {
    return $this->taskMetrics;
  }
}


class_alias(TaskData::class, 'Google_Service_Dataproc_TaskData');
