<?php


namespace Google\Service\Container;

class OperationProgress extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_DONE = 'DONE';
  
  public const STATUS_ABORTING = 'ABORTING';
  protected $collection_key = 'stages';
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  
  public $name;
  protected $stagesType = OperationProgress::class;
  protected $stagesDataType = 'array';
  
  public $status;

  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(OperationProgress::class, 'Google_Service_Container_OperationProgress');
