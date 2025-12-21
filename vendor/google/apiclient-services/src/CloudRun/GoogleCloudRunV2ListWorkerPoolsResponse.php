<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ListWorkerPoolsResponse extends \Google\Collection
{
  protected $collection_key = 'workerPools';
  
  public $nextPageToken;
  protected $workerPoolsType = GoogleCloudRunV2WorkerPool::class;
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


class_alias(GoogleCloudRunV2ListWorkerPoolsResponse::class, 'Google_Service_CloudRun_GoogleCloudRunV2ListWorkerPoolsResponse');
