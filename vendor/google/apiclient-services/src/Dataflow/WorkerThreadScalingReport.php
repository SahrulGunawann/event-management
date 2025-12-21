<?php


namespace Google\Service\Dataflow;

class WorkerThreadScalingReport extends \Google\Model
{
  
  public $currentThreadCount;

  
  public function setCurrentThreadCount($currentThreadCount)
  {
    $this->currentThreadCount = $currentThreadCount;
  }
  
  public function getCurrentThreadCount()
  {
    return $this->currentThreadCount;
  }
}


class_alias(WorkerThreadScalingReport::class, 'Google_Service_Dataflow_WorkerThreadScalingReport');
