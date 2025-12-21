<?php


namespace Google\Service\Dataflow;

class WorkerShutdownNotice extends \Google\Model
{
  
  public $reason;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(WorkerShutdownNotice::class, 'Google_Service_Dataflow_WorkerShutdownNotice');
