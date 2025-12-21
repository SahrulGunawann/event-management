<?php


namespace Google\Service\NetworkSecurity;

class ListAuthorizationPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'authorizationPolicies';
  protected $authorizationPoliciesType = AuthorizationPolicy::class;
  protected $authorizationPoliciesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAuthorizationPolicies($authorizationPolicies)
  {
    $this->authorizationPolicies = $authorizationPolicies;
  }
  
  public function getAuthorizationPolicies()
  {
    return $this->authorizationPolicies;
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


class_alias(ListAuthorizationPoliciesResponse::class, 'Google_Service_NetworkSecurity_ListAuthorizationPoliciesResponse');
