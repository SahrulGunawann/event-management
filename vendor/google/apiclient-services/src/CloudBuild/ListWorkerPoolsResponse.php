<?php


namespace Google\Service\CloudBuild;

class ListWorkerPoolsResponse extends \Google\Collection
{
  protected $collection_key = 'workerPools';
  
  public $nextPageToken;
  protected $workerPoolsType = WorkerPool::class;
  protected $workerPoolsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkerPools($workerPools)
  {
    $this->workerPools = $workerPools;
  }
  
  public function getWorkerPools()
  {
    return $this->workerPools;
  }
}


class_alias(ListWorkerPoolsResponse::class, 'Google_Service_CloudBuild_ListWorkerPoolsResponse');
