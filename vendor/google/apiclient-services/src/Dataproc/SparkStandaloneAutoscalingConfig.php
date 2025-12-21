<?php


namespace Google\Service\Dataproc;

class SparkStandaloneAutoscalingConfig extends \Google\Model
{
  
  public $gracefulDecommissionTimeout;
  
  public $removeOnlyIdleWorkers;
  
  public $scaleDownFactor;
  
  public $scaleDownMinWorkerFraction;
  
  public $scaleUpFactor;
  
  public $scaleUpMinWorkerFraction;

  
  public function setGracefulDecommissionTimeout($gracefulDecommissionTimeout)
  {
    $this->gracefulDecommissionTimeout = $gracefulDecommissionTimeout;
  }
  
  public function getGracefulDecommissionTimeout()
  {
    return $this->gracefulDecommissionTimeout;
  }
  
  public function setRemoveOnlyIdleWorkers($removeOnlyIdleWorkers)
  {
    $this->removeOnlyIdleWorkers = $removeOnlyIdleWorkers;
  }
  
  public function getRemoveOnlyIdleWorkers()
  {
    return $this->removeOnlyIdleWorkers;
  }
  public function setScaleDownFactor($scaleDownFactor)
  {
    $this->scaleDownFactor = $scaleDownFactor;
  }
  public function getScaleDownFactor()
  {
    return $this->scaleDownFactor;
  }
  public function setScaleDownMinWorkerFraction($scaleDownMinWorkerFraction)
  {
    $this->scaleDownMinWorkerFraction = $scaleDownMinWorkerFraction;
  }
  public function getScaleDownMinWorkerFraction()
  {
    return $this->scaleDownMinWorkerFraction;
  }
  public function setScaleUpFactor($scaleUpFactor)
  {
    $this->scaleUpFactor = $scaleUpFactor;
  }
  public function getScaleUpFactor()
  {
    return $this->scaleUpFactor;
  }
  public function setScaleUpMinWorkerFraction($scaleUpMinWorkerFraction)
  {
    $this->scaleUpMinWorkerFraction = $scaleUpMinWorkerFraction;
  }
  public function getScaleUpMinWorkerFraction()
  {
    return $this->scaleUpMinWorkerFraction;
  }
}


class_alias(SparkStandaloneAutoscalingConfig::class, 'Google_Service_Dataproc_SparkStandaloneAutoscalingConfig');
