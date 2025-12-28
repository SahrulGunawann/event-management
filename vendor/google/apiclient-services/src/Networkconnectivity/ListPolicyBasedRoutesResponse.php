<?php


namespace Google\Service\Networkconnectivity;

class ListPolicyBasedRoutesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $policyBasedRoutesType = PolicyBasedRoute::class;
  protected $policyBasedRoutesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicyBasedRoutes($policyBasedRoutes)
  {
    $this->policyBasedRoutes = $policyBasedRoutes;
  }
  
  public function getPolicyBasedRoutes()
  {
    return $this->policyBasedRoutes;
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


class_alias(ListPolicyBasedRoutesResponse::class, 'Google_Service_Networkconnectivity_ListPolicyBasedRoutesResponse');
