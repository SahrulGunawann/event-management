<?php


namespace Google\Service\Dataflow;

class LeaseWorkItemRequest extends \Google\Collection
{
  protected $collection_key = 'workerCapabilities';
  
  public $currentWorkerTime;
  
  public $location;
  
  public $projectNumber;
  
  public $requestedLeaseDuration;
  
  public $unifiedWorkerRequest;
  
  public $workItemTypes;
  
  public $workerCapabilities;
  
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
  
  public function setRequestedLeaseDuration($requestedLeaseDuration)
  {
    $this->requestedLeaseDuration = $requestedLeaseDuration;
  }
  
  public function getRequestedLeaseDuration()
  {
    return $this->requestedLeaseDuration;
  }
  
  public function setUnifiedWorkerRequest($unifiedWorkerRequest)
  {
    $this->unifiedWorkerRequest = $unifiedWorkerRequest;
  }
  
  public function getUnifiedWorkerRequest()
  {
    return $this->unifiedWorkerRequest;
  }
  
  public function setWorkItemTypes($workItemTypes)
  {
    $this->workItemTypes = $workItemTypes;
  }
  
  public function getWorkItemTypes()
  {
    return $this->workItemTypes;
  }
  
  public function setWorkerCapabilities($workerCapabilities)
  {
    $this->workerCapabilities = $workerCapabilities;
  }
  
  public function getWorkerCapabilities()
  {
    return $this->workerCapabilities;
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


class_alias(LeaseWorkItemRequest::class, 'Google_Service_Dataflow_LeaseWorkItemRequest');
