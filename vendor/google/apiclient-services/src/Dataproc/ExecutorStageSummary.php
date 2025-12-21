<?php


namespace Google\Service\Dataproc;

class ExecutorStageSummary extends \Google\Model
{
  
  public $diskBytesSpilled;
  
  public $executorId;
  
  public $failedTasks;
  
  public $inputBytes;
  
  public $inputRecords;
  
  public $isExcludedForStage;
  
  public $killedTasks;
  
  public $memoryBytesSpilled;
  
  public $outputBytes;
  
  public $outputRecords;
  protected $peakMemoryMetricsType = ExecutorMetrics::class;
  protected $peakMemoryMetricsDataType = '';
  
  public $shuffleRead;
  
  public $shuffleReadRecords;
  
  public $shuffleWrite;
  
  public $shuffleWriteRecords;
  
  public $stageAttemptId;
  
  public $stageId;
  
  public $succeededTasks;
  
  public $taskTimeMillis;

  
  public function setDiskBytesSpilled($diskBytesSpilled)
  {
    $this->diskBytesSpilled = $diskBytesSpilled;
  }
  
  public function getDiskBytesSpilled()
  {
    return $this->diskBytesSpilled;
  }
  
  public function setExecutorId($executorId)
  {
    $this->executorId = $executorId;
  }
  
  public function getExecutorId()
  {
    return $this->executorId;
  }
  
  public function setFailedTasks($failedTasks)
  {
    $this->failedTasks = $failedTasks;
  }
  
  public function getFailedTasks()
  {
    return $this->failedTasks;
  }
  
  public function setInputBytes($inputBytes)
  {
    $this->inputBytes = $inputBytes;
  }
  
  public function getInputBytes()
  {
    return $this->inputBytes;
  }
  
  public function setInputRecords($inputRecords)
  {
    $this->inputRecords = $inputRecords;
  }
  
  public function getInputRecords()
  {
    return $this->inputRecords;
  }
  
  public function setIsExcludedForStage($isExcludedForStage)
  {
    $this->isExcludedForStage = $isExcludedForStage;
  }
  
  public function getIsExcludedForStage()
  {
    return $this->isExcludedForStage;
  }
  
  public function setKilledTasks($killedTasks)
  {
    $this->killedTasks = $killedTasks;
  }
  
  public function getKilledTasks()
  {
    return $this->killedTasks;
  }
  
  public function setMemoryBytesSpilled($memoryBytesSpilled)
  {
    $this->memoryBytesSpilled = $memoryBytesSpilled;
  }
  
  public function getMemoryBytesSpilled()
  {
    return $this->memoryBytesSpilled;
  }
  
  public function setOutputBytes($outputBytes)
  {
    $this->outputBytes = $outputBytes;
  }
  
  public function getOutputBytes()
  {
    return $this->outputBytes;
  }
  
  public function setOutputRecords($outputRecords)
  {
    $this->outputRecords = $outputRecords;
  }
  
  public function getOutputRecords()
  {
    return $this->outputRecords;
  }
  
  public function setPeakMemoryMetrics(ExecutorMetrics $peakMemoryMetrics)
  {
    $this->peakMemoryMetrics = $peakMemoryMetrics;
  }
  
  public function getPeakMemoryMetrics()
  {
    return $this->peakMemoryMetrics;
  }
  
  public function setShuffleRead($shuffleRead)
  {
    $this->shuffleRead = $shuffleRead;
  }
  
  public function getShuffleRead()
  {
    return $this->shuffleRead;
  }
  
  public function setShuffleReadRecords($shuffleReadRecords)
  {
    $this->shuffleReadRecords = $shuffleReadRecords;
  }
  
  public function getShuffleReadRecords()
  {
    return $this->shuffleReadRecords;
  }
  
  public function setShuffleWrite($shuffleWrite)
  {
    $this->shuffleWrite = $shuffleWrite;
  }
  
  public function getShuffleWrite()
  {
    return $this->shuffleWrite;
  }
  
  public function setShuffleWriteRecords($shuffleWriteRecords)
  {
    $this->shuffleWriteRecords = $shuffleWriteRecords;
  }
  
  public function getShuffleWriteRecords()
  {
    return $this->shuffleWriteRecords;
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
  
  public function setSucceededTasks($succeededTasks)
  {
    $this->succeededTasks = $succeededTasks;
  }
  
  public function getSucceededTasks()
  {
    return $this->succeededTasks;
  }
  
  public function setTaskTimeMillis($taskTimeMillis)
  {
    $this->taskTimeMillis = $taskTimeMillis;
  }
  
  public function getTaskTimeMillis()
  {
    return $this->taskTimeMillis;
  }
}


class_alias(ExecutorStageSummary::class, 'Google_Service_Dataproc_ExecutorStageSummary');
