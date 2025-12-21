<?php


namespace Google\Service\AccessContextManager;

class ListAccessPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'accessPolicies';
  protected $accessPoliciesType = AccessPolicy::class;
  protected $accessPoliciesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccessPolicies($accessPolicies)
  {
    $this->accessPolicies = $accessPolicies;
  }
  
  public function getAccessPolicies()
  {
    return $this->accessPolicies;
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


class_alias(ListAccessPoliciesResponse::class, 'Google_Service_AccessContextManager_ListAccessPoliciesResponse');
