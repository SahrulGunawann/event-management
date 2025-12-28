<?php


namespace Google\Service\Dataflow;

class StageSummary extends \Google\Collection
{
  
  public const STATE_EXECUTION_STATE_UNKNOWN = 'EXECUTION_STATE_UNKNOWN';
  
  public const STATE_EXECUTION_STATE_NOT_STARTED = 'EXECUTION_STATE_NOT_STARTED';
  
  public const STATE_EXECUTION_STATE_RUNNING = 'EXECUTION_STATE_RUNNING';
  
  public const STATE_EXECUTION_STATE_SUCCEEDED = 'EXECUTION_STATE_SUCCEEDED';
  
  public const STATE_EXECUTION_STATE_FAILED = 'EXECUTION_STATE_FAILED';
  
  public const STATE_EXECUTION_STATE_CANCELLED = 'EXECUTION_STATE_CANCELLED';
  protected $collection_key = 'metrics';
  
  public $endTime;
  protected $metricsType = MetricUpdate::class;
  protected $metricsDataType = 'array';
  protected $progressType = ProgressTimeseries::class;
  protected $progressDataType = '';
  
  public $stageId;
  
  public $startTime;
  
  public $state;
  protected $stragglerSummaryType = StragglerSummary::class;
  protected $stragglerSummaryDataType = '';

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setProgress(ProgressTimeseries $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setStageId($stageId)
  {
    $this->stageId = $stageId;
  }
  
  public function getStageId()
  {
    return $this->stageId;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStragglerSummary(StragglerSummary $stragglerSummary)
  {
    $this->stragglerSummary = $stragglerSummary;
  }
  
  public function getStragglerSummary()
  {
    return $this->stragglerSummary;
  }
}


class_alias(StageSummary::class, 'Google_Service_Dataflow_StageSummary');
