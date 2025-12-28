<?php


namespace Google\Service\Dataflow;

class WorkerDetails extends \Google\Collection
{
  protected $collection_key = 'workItems';
  protected $workItemsType = WorkItemDetails::class;
  protected $workItemsDataType = 'array';
  
  public $workerName;

  
  public function setWorkItems($workItems)
  {
    $this->workItems = $workItems;
  }
  
  public function getWorkItems()
  {
    return $this->workItems;
  }
  
  public function setWorkerName($workerName)
  {
    $this->workerName = $workerName;
  }
  
  public function getWorkerName()
  {
    return $this->workerName;
  }
}


class_alias(WorkerDetails::class, 'Google_Service_Dataflow_WorkerDetails');
