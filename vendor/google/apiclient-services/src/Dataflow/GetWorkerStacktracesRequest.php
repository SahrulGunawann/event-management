<?php


namespace Google\Service\Dataflow;

class GetWorkerStacktracesRequest extends \Google\Model
{
  
  public $workerId;

  
  public function setWorkerId($workerId)
  {
    $this->workerId = $workerId;
  }
  
  public function getWorkerId()
  {
    return $this->workerId;
  }
}


class_alias(GetWorkerStacktracesRequest::class, 'Google_Service_Dataflow_GetWorkerStacktracesRequest');
