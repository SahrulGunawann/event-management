<?php


namespace Google\Service\Networkconnectivity;

class ListServiceConnectionPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serviceConnectionPoliciesType = ServiceConnectionPolicy::class;
  protected $serviceConnectionPoliciesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceConnectionPolicies($serviceConnectionPolicies)
  {
    $this->serviceConnectionPolicies = $serviceConnectionPolicies;
  }
  
  public function getServiceConnectionPolicies()
  {
    return $this->serviceConnectionPolicies;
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


class_alias(ListServiceConnectionPoliciesResponse::class, 'Google_Service_Networkconnectivity_ListServiceConnectionPoliciesResponse');
