<?php


namespace Google\Service\Dataproc;

class TaskMetrics extends \Google\Model
{
  
  public $diskBytesSpilled;
  
  public $executorCpuTimeNanos;
  
  public $executorDeserializeCpuTimeNanos;
  
  public $executorDeserializeTimeMillis;
  
  public $executorRunTimeMillis;
  protected $inputMetricsType = InputMetrics::class;
  protected $inputMetricsDataType = '';
  
  public $jvmGcTimeMillis;
  
  public $memoryBytesSpilled;
  protected $outputMetricsType = OutputMetrics::class;
  protected $outputMetricsDataType = '';
  
  public $peakExecutionMemoryBytes;
  
  public $resultSerializationTimeMillis;
  
  public $resultSize;
  protected $shuffleReadMetricsType = ShuffleReadMetrics::class;
  protected $shuffleReadMetricsDataType = '';
  protected $shuffleWriteMetricsType = ShuffleWriteMetrics::class;
  protected $shuffleWriteMetricsDataType = '';

  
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
  
  public function setInputMetrics(InputMetrics $inputMetrics)
  {
    $this->inputMetrics = $inputMetrics;
  }
  
  public function getInputMetrics()
  {
    return $this->inputMetrics;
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
  
  public function setOutputMetrics(OutputMetrics $outputMetrics)
  {
    $this->outputMetrics = $outputMetrics;
  }
  
  public function getOutputMetrics()
  {
    return $this->outputMetrics;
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
  
  public function setShuffleReadMetrics(ShuffleReadMetrics $shuffleReadMetrics)
  {
    $this->shuffleReadMetrics = $shuffleReadMetrics;
  }
  
  public function getShuffleReadMetrics()
  {
    return $this->shuffleReadMetrics;
  }
  
  public function setShuffleWriteMetrics(ShuffleWriteMetrics $shuffleWriteMetrics)
  {
    $this->shuffleWriteMetrics = $shuffleWriteMetrics;
  }
  
  public function getShuffleWriteMetrics()
  {
    return $this->shuffleWriteMetrics;
  }
}


class_alias(TaskMetrics::class, 'Google_Service_Dataproc_TaskMetrics');
