<?php


namespace Google\Service\Compute;

class FirewallPoliciesScopedList extends \Google\Collection
{
  protected $collection_key = 'firewallPolicies';
  protected $firewallPoliciesType = FirewallPolicy::class;
  protected $firewallPoliciesDataType = 'array';
  protected $warningType = FirewallPoliciesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setFirewallPolicies($firewallPolicies)
  {
    $this->firewallPolicies = $firewallPolicies;
  }
  
  public function getFirewallPolicies()
  {
    return $this->firewallPolicies;
  }
  
  public function setWarning(FirewallPoliciesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(FirewallPoliciesScopedList::class, 'Google_Service_Compute_FirewallPoliciesScopedList');
