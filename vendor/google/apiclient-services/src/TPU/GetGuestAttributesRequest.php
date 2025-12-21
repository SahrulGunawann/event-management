<?php


namespace Google\Service\TPU;

class GetGuestAttributesRequest extends \Google\Collection
{
  protected $collection_key = 'workerIds';
  
  public $queryPath;
  
  public $workerIds;

  
  public function setQueryPath($queryPath)
  {
    $this->queryPath = $queryPath;
  }
  
  public function getQueryPath()
  {
    return $this->queryPath;
  }
  
  public function setWorkerIds($workerIds)
  {
    $this->workerIds = $workerIds;
  }
  
  public function getWorkerIds()
  {
    return $this->workerIds;
  }
}


class_alias(GetGuestAttributesRequest::class, 'Google_Service_TPU_GetGuestAttributesRequest');
