<?php


namespace Google\Service\AndroidManagement;

class ListPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $nextPageToken;
  protected $policiesType = Policy::class;
  protected $policiesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(ListPoliciesResponse::class, 'Google_Service_AndroidManagement_ListPoliciesResponse');
