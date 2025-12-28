<?php


namespace Google\Service\NetworkSecurity;

class ListGatewaySecurityPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gatewaySecurityPoliciesType = GatewaySecurityPolicy::class;
  protected $gatewaySecurityPoliciesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGatewaySecurityPolicies($gatewaySecurityPolicies)
  {
    $this->gatewaySecurityPolicies = $gatewaySecurityPolicies;
  }
  
  public function getGatewaySecurityPolicies()
  {
    return $this->gatewaySecurityPolicies;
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


class_alias(ListGatewaySecurityPoliciesResponse::class, 'Google_Service_NetworkSecurity_ListGatewaySecurityPoliciesResponse');
