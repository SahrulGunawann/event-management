<?php


namespace Google\Service\Bigquery;

class ListRowAccessPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'rowAccessPolicies';
  
  public $nextPageToken;
  protected $rowAccessPoliciesType = RowAccessPolicy::class;
  protected $rowAccessPoliciesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRowAccessPolicies($rowAccessPolicies)
  {
    $this->rowAccessPolicies = $rowAccessPolicies;
  }
  
  public function getRowAccessPolicies()
  {
    return $this->rowAccessPolicies;
  }
}


class_alias(ListRowAccessPoliciesResponse::class, 'Google_Service_Bigquery_ListRowAccessPoliciesResponse');
