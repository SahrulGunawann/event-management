<?php


namespace Google\Service\Dataflow;

class ReportWorkItemStatusRequest extends \Google\Collection
{
  protected $collection_key = 'workItemStatuses';
  
  public $currentWorkerTime;
  
  public $location;
  
  public $projectNumber;
  
  public $unifiedWorkerRequest;
  protected $workItemStatusesType = WorkItemStatus::class;
  protected $workItemStatusesDataType = 'array';
  
  public $workerId;

  
  public function setCurrentWorkerTime($currentWorkerTime)
  {
    $this->currentWorkerTime = $currentWorkerTime;
  }
  
  public function getCurrentWorkerTime()
  {
    return $this->currentWorkerTime;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
  
  public function setUnifiedWorkerRequest($unifiedWorkerRequest)
  {
    $this->unifiedWorkerRequest = $unifiedWorkerRequest;
  }
  
  public function getUnifiedWorkerRequest()
  {
    return $this->unifiedWorkerRequest;
  }
  
  public function setWorkItemStatuses($workItemStatuses)
  {
    $this->workItemStatuses = $workItemStatuses;
  }
  
  public function getWorkItemStatuses()
  {
    return $this->workItemStatuses;
  }
  
  public function setWorkerId($workerId)
  {
    $this->workerId = $workerId;
  }
  
  public function getWorkerId()
  {
    return $this->workerId;
  }
}


class_alias(ReportWorkItemStatusRequest::class, 'Google_Service_Dataflow_ReportWorkItemStatusRequest');
