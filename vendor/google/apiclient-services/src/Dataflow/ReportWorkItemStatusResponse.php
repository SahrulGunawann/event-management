<?php


namespace Google\Service\Dataflow;

class ReportWorkItemStatusResponse extends \Google\Collection
{
  protected $collection_key = 'workItemServiceStates';
  
  public $unifiedWorkerResponse;
  protected $workItemServiceStatesType = WorkItemServiceState::class;
  protected $workItemServiceStatesDataType = 'array';

  
  public function setUnifiedWorkerResponse($unifiedWorkerResponse)
  {
    $this->unifiedWorkerResponse = $unifiedWorkerResponse;
  }
  
  public function getUnifiedWorkerResponse()
  {
    return $this->unifiedWorkerResponse;
  }
  
  public function setWorkItemServiceStates($workItemServiceStates)
  {
    $this->workItemServiceStates = $workItemServiceStates;
  }
  
  public function getWorkItemServiceStates()
  {
    return $this->workItemServiceStates;
  }
}


class_alias(ReportWorkItemStatusResponse::class, 'Google_Service_Dataflow_ReportWorkItemStatusResponse');
