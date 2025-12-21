<?php


namespace Google\Service\NetworkSecurity;

class ListFirewallEndpointsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $firewallEndpointsType = FirewallEndpoint::class;
  protected $firewallEndpointsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setFirewallEndpoints($firewallEndpoints)
  {
    $this->firewallEndpoints = $firewallEndpoints;
  }
  
  public function getFirewallEndpoints()
  {
    return $this->firewallEndpoints;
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


class_alias(ListFirewallEndpointsResponse::class, 'Google_Service_NetworkSecurity_ListFirewallEndpointsResponse');
