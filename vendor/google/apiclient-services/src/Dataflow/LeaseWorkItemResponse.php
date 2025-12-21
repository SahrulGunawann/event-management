<?php


namespace Google\Service\Dataflow;

class LeaseWorkItemResponse extends \Google\Collection
{
  protected $collection_key = 'workItems';
  
  public $unifiedWorkerResponse;
  protected $workItemsType = WorkItem::class;
  protected $workItemsDataType = 'array';

  
  public function setUnifiedWorkerResponse($unifiedWorkerResponse)
  {
    $this->unifiedWorkerResponse = $unifiedWorkerResponse;
  }
  
  public function getUnifiedWorkerResponse()
  {
    return $this->unifiedWorkerResponse;
  }
  
  public function setWorkItems($workItems)
  {
    $this->workItems = $workItems;
  }
  
  public function getWorkItems()
  {
    return $this->workItems;
  }
}


class_alias(LeaseWorkItemResponse::class, 'Google_Service_Dataflow_LeaseWorkItemResponse');
