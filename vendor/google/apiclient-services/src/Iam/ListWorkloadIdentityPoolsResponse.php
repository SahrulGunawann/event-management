<?php


namespace Google\Service\Iam;

class ListWorkloadIdentityPoolsResponse extends \Google\Collection
{
  protected $collection_key = 'workloadIdentityPools';
  
  public $nextPageToken;
  protected $workloadIdentityPoolsType = WorkloadIdentityPool::class;
  protected $workloadIdentityPoolsDataType = 'array';
  public $workloadIdentityPools;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkloadIdentityPools($workloadIdentityPools)
  {
    $this->workloadIdentityPools = $workloadIdentityPools;
  }
  
  public function getWorkloadIdentityPools()
  {
    return $this->workloadIdentityPools;
  }
}


class_alias(ListWorkloadIdentityPoolsResponse::class, 'Google_Service_Iam_ListWorkloadIdentityPoolsResponse');
