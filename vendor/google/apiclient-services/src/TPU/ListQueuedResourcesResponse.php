<?php


namespace Google\Service\TPU;

class ListQueuedResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $queuedResourcesType = QueuedResource::class;
  protected $queuedResourcesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQueuedResources($queuedResources)
  {
    $this->queuedResources = $queuedResources;
  }
  
  public function getQueuedResources()
  {
    return $this->queuedResources;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListQueuedResourcesResponse::class, 'Google_Service_TPU_ListQueuedResourcesResponse');
