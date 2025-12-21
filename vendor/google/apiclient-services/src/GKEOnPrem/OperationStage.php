<?php


namespace Google\Service\GKEOnPrem;

class OperationStage extends \Google\Collection
{
  
  public const STAGE_STAGE_UNSPECIFIED = 'STAGE_UNSPECIFIED';
  
  public const STAGE_PREFLIGHT_CHECK = 'PREFLIGHT_CHECK';
  
  public const STAGE_CONFIGURE = 'CONFIGURE';
  
  public const STAGE_DEPLOY = 'DEPLOY';
  
  public const STAGE_HEALTH_CHECK = 'HEALTH_CHECK';
  
  public const STAGE_UPDATE = 'UPDATE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'metrics';
  
  public $endTime;
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  
  public $stage;
  
  public $startTime;
  
  public $state;

  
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
  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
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
}


class_alias(OperationStage::class, 'Google_Service_GKEOnPrem_OperationStage');
