<?php


namespace Google\Service\Iam;

class ListWorkloadIdentityPoolProvidersResponse extends \Google\Collection
{
  protected $collection_key = 'workloadIdentityPoolProviders';
  
  public $nextPageToken;
  protected $workloadIdentityPoolProvidersType = WorkloadIdentityPoolProvider::class;
  protected $workloadIdentityPoolProvidersDataType = 'array';
  public $workloadIdentityPoolProviders;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkloadIdentityPoolProviders($workloadIdentityPoolProviders)
  {
    $this->workloadIdentityPoolProviders = $workloadIdentityPoolProviders;
  }
  
  public function getWorkloadIdentityPoolProviders()
  {
    return $this->workloadIdentityPoolProviders;
  }
}


class_alias(ListWorkloadIdentityPoolProvidersResponse::class, 'Google_Service_Iam_ListWorkloadIdentityPoolProvidersResponse');
