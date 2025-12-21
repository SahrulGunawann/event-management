<?php


namespace Google\Service\NetworkSecurity;

class ListFirewallEndpointAssociationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $firewallEndpointAssociationsType = FirewallEndpointAssociation::class;
  protected $firewallEndpointAssociationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setFirewallEndpointAssociations($firewallEndpointAssociations)
  {
    $this->firewallEndpointAssociations = $firewallEndpointAssociations;
  }
  
  public function getFirewallEndpointAssociations()
  {
    return $this->firewallEndpointAssociations;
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


class_alias(ListFirewallEndpointAssociationsResponse::class, 'Google_Service_NetworkSecurity_ListFirewallEndpointAssociationsResponse');
