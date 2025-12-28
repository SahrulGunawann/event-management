<?php


namespace Google\Service\Dataproc;

class StreamingQueryProgress extends \Google\Collection
{
  protected $collection_key = 'stateOperators';
  
  public $batchDuration;
  
  public $batchId;
  
  public $durationMillis;
  
  public $eventTime;
  
  public $name;
  
  public $observedMetrics;
  
  public $runId;
  protected $sinkType = SinkProgress::class;
  protected $sinkDataType = '';
  protected $sourcesType = SourceProgress::class;
  protected $sourcesDataType = 'array';
  protected $stateOperatorsType = StateOperatorProgress::class;
  protected $stateOperatorsDataType = 'array';
  
  public $streamingQueryProgressId;
  
  public $timestamp;

  
  public function setBatchDuration($batchDuration)
  {
    $this->batchDuration = $batchDuration;
  }
  
  public function getBatchDuration()
  {
    return $this->batchDuration;
  }
  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setDurationMillis($durationMillis)
  {
    $this->durationMillis = $durationMillis;
  }
  
  public function getDurationMillis()
  {
    return $this->durationMillis;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObservedMetrics($observedMetrics)
  {
    $this->observedMetrics = $observedMetrics;
  }
  
  public function getObservedMetrics()
  {
    return $this->observedMetrics;
  }
  
  public function setRunId($runId)
  {
    $this->runId = $runId;
  }
  
  public function getRunId()
  {
    return $this->runId;
  }
  
  public function setSink(SinkProgress $sink)
  {
    $this->sink = $sink;
  }
  
  public function getSink()
  {
    return $this->sink;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setStateOperators($stateOperators)
  {
    $this->stateOperators = $stateOperators;
  }
  
  public function getStateOperators()
  {
    return $this->stateOperators;
  }
  
  public function setStreamingQueryProgressId($streamingQueryProgressId)
  {
    $this->streamingQueryProgressId = $streamingQueryProgressId;
  }
  
  public function getStreamingQueryProgressId()
  {
    return $this->streamingQueryProgressId;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(StreamingQueryProgress::class, 'Google_Service_Dataproc_StreamingQueryProgress');
