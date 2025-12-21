<?php


namespace Google\Service\NetworkServices;

class ListEndpointPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $endpointPoliciesType = EndpointPolicy::class;
  protected $endpointPoliciesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setEndpointPolicies($endpointPolicies)
  {
    $this->endpointPolicies = $endpointPolicies;
  }
  
  public function getEndpointPolicies()
  {
    return $this->endpointPolicies;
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


class_alias(ListEndpointPoliciesResponse::class, 'Google_Service_NetworkServices_ListEndpointPoliciesResponse');
