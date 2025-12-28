<?php


namespace Google\Service\BigQueryDataPolicyService;

class ListDataPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'dataPolicies';
  protected $dataPoliciesType = DataPolicy::class;
  protected $dataPoliciesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataPolicies($dataPolicies)
  {
    $this->dataPolicies = $dataPolicies;
  }
  
  public function getDataPolicies()
  {
    return $this->dataPolicies;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDataPoliciesResponse::class, 'Google_Service_BigQueryDataPolicyService_ListDataPoliciesResponse');
