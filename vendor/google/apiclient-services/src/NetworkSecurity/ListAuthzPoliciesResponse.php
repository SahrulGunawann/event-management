<?php


namespace Google\Service\NetworkSecurity;

class ListAuthzPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $authzPoliciesType = AuthzPolicy::class;
  protected $authzPoliciesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAuthzPolicies($authzPolicies)
  {
    $this->authzPolicies = $authzPolicies;
  }
  
  public function getAuthzPolicies()
  {
    return $this->authzPolicies;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListAuthzPoliciesResponse::class, 'Google_Service_NetworkSecurity_ListAuthzPoliciesResponse');
