<?php


namespace Google\Service\Dataflow;

class RuntimeUpdatableParams extends \Google\Model
{
  
  public $maxNumWorkers;
  
  public $minNumWorkers;
  
  public $workerUtilizationHint;

  
  public function setMaxNumWorkers($maxNumWorkers)
  {
    $this->maxNumWorkers = $maxNumWorkers;
  }
  
  public function getMaxNumWorkers()
  {
    return $this->maxNumWorkers;
  }
  
  public function setMinNumWorkers($minNumWorkers)
  {
    $this->minNumWorkers = $minNumWorkers;
  }
  
  public function getMinNumWorkers()
  {
    return $this->minNumWorkers;
  }
  public function setWorkerUtilizationHint($workerUtilizationHint)
  {
    $this->workerUtilizationHint = $workerUtilizationHint;
  }
  public function getWorkerUtilizationHint()
  {
    return $this->workerUtilizationHint;
  }
}


class_alias(RuntimeUpdatableParams::class, 'Google_Service_Dataflow_RuntimeUpdatableParams');
