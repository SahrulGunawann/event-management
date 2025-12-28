<?php


namespace Google\Service\VMwareEngine;

class ListNetworkPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $networkPoliciesType = NetworkPolicy::class;
  protected $networkPoliciesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setNetworkPolicies($networkPolicies)
  {
    $this->networkPolicies = $networkPolicies;
  }
  
  public function getNetworkPolicies()
  {
    return $this->networkPolicies;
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


class_alias(ListNetworkPoliciesResponse::class, 'Google_Service_VMwareEngine_ListNetworkPoliciesResponse');
