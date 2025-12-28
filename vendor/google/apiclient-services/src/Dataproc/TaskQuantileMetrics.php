<?php


namespace Google\Service\Dataproc;

class TaskQuantileMetrics extends \Google\Model
{
  protected $diskBytesSpilledType = Quantiles::class;
  protected $diskBytesSpilledDataType = '';
  protected $durationMillisType = Quantiles::class;
  protected $durationMillisDataType = '';
  protected $executorCpuTimeNanosType = Quantiles::class;
  protected $executorCpuTimeNanosDataType = '';
  protected $executorDeserializeCpuTimeNanosType = Quantiles::class;
  protected $executorDeserializeCpuTimeNanosDataType = '';
  protected $executorDeserializeTimeMillisType = Quantiles::class;
  protected $executorDeserializeTimeMillisDataType = '';
  protected $executorRunTimeMillisType = Quantiles::class;
  protected $executorRunTimeMillisDataType = '';
  protected $gettingResultTimeMillisType = Quantiles::class;
  protected $gettingResultTimeMillisDataType = '';
  protected $inputMetricsType = InputQuantileMetrics::class;
  protected $inputMetricsDataType = '';
  protected $jvmGcTimeMillisType = Quantiles::class;
  protected $jvmGcTimeMillisDataType = '';
  protected $memoryBytesSpilledType = Quantiles::class;
  protected $memoryBytesSpilledDataType = '';
  protected $outputMetricsType = OutputQuantileMetrics::class;
  protected $outputMetricsDataType = '';
  protected $peakExecutionMemoryBytesType = Quantiles::class;
  protected $peakExecutionMemoryBytesDataType = '';
  protected $resultSerializationTimeMillisType = Quantiles::class;
  protected $resultSerializationTimeMillisDataType = '';
  protected $resultSizeType = Quantiles::class;
  protected $resultSizeDataType = '';
  protected $schedulerDelayMillisType = Quantiles::class;
  protected $schedulerDelayMillisDataType = '';
  protected $shuffleReadMetricsType = ShuffleReadQuantileMetrics::class;
  protected $shuffleReadMetricsDataType = '';
  protected $shuffleWriteMetricsType = ShuffleWriteQuantileMetrics::class;
  protected $shuffleWriteMetricsDataType = '';

  
  public function setDiskBytesSpilled(Quantiles $diskBytesSpilled)
  {
    $this->diskBytesSpilled = $diskBytesSpilled;
  }
  
  public function getDiskBytesSpilled()
  {
    return $this->diskBytesSpilled;
  }
  
  public function setDurationMillis(Quantiles $durationMillis)
  {
    $this->durationMillis = $durationMillis;
  }
  
  public function getDurationMillis()
  {
    return $this->durationMillis;
  }
  
  public function setExecutorCpuTimeNanos(Quantiles $executorCpuTimeNanos)
  {
    $this->executorCpuTimeNanos = $executorCpuTimeNanos;
  }
  
  public function getExecutorCpuTimeNanos()
  {
    return $this->executorCpuTimeNanos;
  }
  
  public function setExecutorDeserializeCpuTimeNanos(Quantiles $executorDeserializeCpuTimeNanos)
  {
    $this->executorDeserializeCpuTimeNanos = $executorDeserializeCpuTimeNanos;
  }
  
  public function getExecutorDeserializeCpuTimeNanos()
  {
    return $this->executorDeserializeCpuTimeNanos;
  }
  
  public function setExecutorDeserializeTimeMillis(Quantiles $executorDeserializeTimeMillis)
  {
    $this->executorDeserializeTimeMillis = $executorDeserializeTimeMillis;
  }
  
  public function getExecutorDeserializeTimeMillis()
  {
    return $this->executorDeserializeTimeMillis;
  }
  
  public function setExecutorRunTimeMillis(Quantiles $executorRunTimeMillis)
  {
    $this->executorRunTimeMillis = $executorRunTimeMillis;
  }
  
  public function getExecutorRunTimeMillis()
  {
    return $this->executorRunTimeMillis;
  }
  
  public function setGettingResultTimeMillis(Quantiles $gettingResultTimeMillis)
  {
    $this->gettingResultTimeMillis = $gettingResultTimeMillis;
  }
  
  public function getGettingResultTimeMillis()
  {
    return $this->gettingResultTimeMillis;
  }
  
  public function setInputMetrics(InputQuantileMetrics $inputMetrics)
  {
    $this->inputMetrics = $inputMetrics;
  }
  
  public function getInputMetrics()
  {
    return $this->inputMetrics;
  }
  
  public function setJvmGcTimeMillis(Quantiles $jvmGcTimeMillis)
  {
    $this->jvmGcTimeMillis = $jvmGcTimeMillis;
  }
  
  public function getJvmGcTimeMillis()
  {
    return $this->jvmGcTimeMillis;
  }
  
  public function setMemoryBytesSpilled(Quantiles $memoryBytesSpilled)
  {
    $this->memoryBytesSpilled = $memoryBytesSpilled;
  }
  
  public function getMemoryBytesSpilled()
  {
    return $this->memoryBytesSpilled;
  }
  
  public function setOutputMetrics(OutputQuantileMetrics $outputMetrics)
  {
    $this->outputMetrics = $outputMetrics;
  }
  
  public function getOutputMetrics()
  {
    return $this->outputMetrics;
  }
  
  public function setPeakExecutionMemoryBytes(Quantiles $peakExecutionMemoryBytes)
  {
    $this->peakExecutionMemoryBytes = $peakExecutionMemoryBytes;
  }
  
  public function getPeakExecutionMemoryBytes()
  {
    return $this->peakExecutionMemoryBytes;
  }
  
  public function setResultSerializationTimeMillis(Quantiles $resultSerializationTimeMillis)
  {
    $this->resultSerializationTimeMillis = $resultSerializationTimeMillis;
  }
  
  public function getResultSerializationTimeMillis()
  {
    return $this->resultSerializationTimeMillis;
  }
  
  public function setResultSize(Quantiles $resultSize)
  {
    $this->resultSize = $resultSize;
  }
  
  public function getResultSize()
  {
    return $this->resultSize;
  }
  
  public function setSchedulerDelayMillis(Quantiles $schedulerDelayMillis)
  {
    $this->schedulerDelayMillis = $schedulerDelayMillis;
  }
  
  public function getSchedulerDelayMillis()
  {
    return $this->schedulerDelayMillis;
  }
  
  public function setShuffleReadMetrics(ShuffleReadQuantileMetrics $shuffleReadMetrics)
  {
    $this->shuffleReadMetrics = $shuffleReadMetrics;
  }
  
  public function getShuffleReadMetrics()
  {
    return $this->shuffleReadMetrics;
  }
  
  public function setShuffleWriteMetrics(ShuffleWriteQuantileMetrics $shuffleWriteMetrics)
  {
    $this->shuffleWriteMetrics = $shuffleWriteMetrics;
  }
  
  public function getShuffleWriteMetrics()
  {
    return $this->shuffleWriteMetrics;
  }
}


class_alias(TaskQuantileMetrics::class, 'Google_Service_Dataproc_TaskQuantileMetrics');
