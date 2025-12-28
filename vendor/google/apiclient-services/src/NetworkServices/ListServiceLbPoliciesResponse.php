<?php


namespace Google\Service\NetworkServices;

class ListServiceLbPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serviceLbPoliciesType = ServiceLbPolicy::class;
  protected $serviceLbPoliciesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceLbPolicies($serviceLbPolicies)
  {
    $this->serviceLbPolicies = $serviceLbPolicies;
  }
  
  public function getServiceLbPolicies()
  {
    return $this->serviceLbPolicies;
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


class_alias(ListServiceLbPoliciesResponse::class, 'Google_Service_NetworkServices_ListServiceLbPoliciesResponse');
