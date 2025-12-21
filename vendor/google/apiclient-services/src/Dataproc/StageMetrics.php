<?php


namespace Google\Service\Dataproc;

class StageMetrics extends \Google\Model
{
  
  public $diskBytesSpilled;
  
  public $executorCpuTimeNanos;
  
  public $executorDeserializeCpuTimeNanos;
  
  public $executorDeserializeTimeMillis;
  
  public $executorRunTimeMillis;
  
  public $jvmGcTimeMillis;
  
  public $memoryBytesSpilled;
  
  public $peakExecutionMemoryBytes;
  
  public $resultSerializationTimeMillis;
  
  public $resultSize;
  protected $stageInputMetricsType = StageInputMetrics::class;
  protected $stageInputMetricsDataType = '';
  protected $stageOutputMetricsType = StageOutputMetrics::class;
  protected $stageOutputMetricsDataType = '';
  protected $stageShuffleReadMetricsType = StageShuffleReadMetrics::class;
  protected $stageShuffleReadMetricsDataType = '';
  protected $stageShuffleWriteMetricsType = StageShuffleWriteMetrics::class;
  protected $stageShuffleWriteMetricsDataType = '';

  
  public function setDiskBytesSpilled($diskBytesSpilled)
  {
    $this->diskBytesSpilled = $diskBytesSpilled;
  }
  
  public function getDiskBytesSpilled()
  {
    return $this->diskBytesSpilled;
  }
  
  public function setExecutorCpuTimeNanos($executorCpuTimeNanos)
  {
    $this->executorCpuTimeNanos = $executorCpuTimeNanos;
  }
  
  public function getExecutorCpuTimeNanos()
  {
    return $this->executorCpuTimeNanos;
  }
  
  public function setExecutorDeserializeCpuTimeNanos($executorDeserializeCpuTimeNanos)
  {
    $this->executorDeserializeCpuTimeNanos = $executorDeserializeCpuTimeNanos;
  }
  
  public function getExecutorDeserializeCpuTimeNanos()
  {
    return $this->executorDeserializeCpuTimeNanos;
  }
  
  public function setExecutorDeserializeTimeMillis($executorDeserializeTimeMillis)
  {
    $this->executorDeserializeTimeMillis = $executorDeserializeTimeMillis;
  }
  
  public function getExecutorDeserializeTimeMillis()
  {
    return $this->executorDeserializeTimeMillis;
  }
  
  public function setExecutorRunTimeMillis($executorRunTimeMillis)
  {
    $this->executorRunTimeMillis = $executorRunTimeMillis;
  }
  
  public function getExecutorRunTimeMillis()
  {
    return $this->executorRunTimeMillis;
  }
  
  public function setJvmGcTimeMillis($jvmGcTimeMillis)
  {
    $this->jvmGcTimeMillis = $jvmGcTimeMillis;
  }
  
  public function getJvmGcTimeMillis()
  {
    return $this->jvmGcTimeMillis;
  }
  
  public function setMemoryBytesSpilled($memoryBytesSpilled)
  {
    $this->memoryBytesSpilled = $memoryBytesSpilled;
  }
  
  public function getMemoryBytesSpilled()
  {
    return $this->memoryBytesSpilled;
  }
  
  public function setPeakExecutionMemoryBytes($peakExecutionMemoryBytes)
  {
    $this->peakExecutionMemoryBytes = $peakExecutionMemoryBytes;
  }
  
  public function getPeakExecutionMemoryBytes()
  {
    return $this->peakExecutionMemoryBytes;
  }
  
  public function setResultSerializationTimeMillis($resultSerializationTimeMillis)
  {
    $this->resultSerializationTimeMillis = $resultSerializationTimeMillis;
  }
  
  public function getResultSerializationTimeMillis()
  {
    return $this->resultSerializationTimeMillis;
  }
  
  public function setResultSize($resultSize)
  {
    $this->resultSize = $resultSize;
  }
  
  public function getResultSize()
  {
    return $this->resultSize;
  }
  
  public function setStageInputMetrics(StageInputMetrics $stageInputMetrics)
  {
    $this->stageInputMetrics = $stageInputMetrics;
  }
  
  public function getStageInputMetrics()
  {
    return $this->stageInputMetrics;
  }
  
  public function setStageOutputMetrics(StageOutputMetrics $stageOutputMetrics)
  {
    $this->stageOutputMetrics = $stageOutputMetrics;
  }
  
  public function getStageOutputMetrics()
  {
    return $this->stageOutputMetrics;
  }
  
  public function setStageShuffleReadMetrics(StageShuffleReadMetrics $stageShuffleReadMetrics)
  {
    $this->stageShuffleReadMetrics = $stageShuffleReadMetrics;
  }
  
  public function getStageShuffleReadMetrics()
  {
    return $this->stageShuffleReadMetrics;
  }
  
  public function setStageShuffleWriteMetrics(StageShuffleWriteMetrics $stageShuffleWriteMetrics)
  {
    $this->stageShuffleWriteMetrics = $stageShuffleWriteMetrics;
  }
  
  public function getStageShuffleWriteMetrics()
  {
    return $this->stageShuffleWriteMetrics;
  }
}


class_alias(StageMetrics::class, 'Google_Service_Dataproc_StageMetrics');
