<?php


namespace Google\Service\Compute;

class RegionNetworkFirewallPoliciesGetEffectiveFirewallsResponse extends \Google\Collection
{
  protected $collection_key = 'firewalls';
  protected $firewallPolicysType = RegionNetworkFirewallPoliciesGetEffectiveFirewallsResponseEffectiveFirewallPolicy::class;
  protected $firewallPolicysDataType = 'array';
  protected $firewallsType = Firewall::class;
  protected $firewallsDataType = 'array';

  
  public function setFirewallPolicys($firewallPolicys)
  {
    $this->firewallPolicys = $firewallPolicys;
  }
  
  public function getFirewallPolicys()
  {
    return $this->firewallPolicys;
  }
  
  public function setFirewalls($firewalls)
  {
    $this->firewalls = $firewalls;
  }
  
  public function getFirewalls()
  {
    return $this->firewalls;
  }
}


class_alias(RegionNetworkFirewallPoliciesGetEffectiveFirewallsResponse::class, 'Google_Service_Compute_RegionNetworkFirewallPoliciesGetEffectiveFirewallsResponse');
