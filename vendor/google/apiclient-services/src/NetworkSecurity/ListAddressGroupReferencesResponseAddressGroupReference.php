<?php


namespace Google\Service\NetworkSecurity;

class ListAddressGroupReferencesResponseAddressGroupReference extends \Google\Model
{
  
  public $firewallPolicy;
  
  public $rulePriority;
  
  public $securityPolicy;

  
  public function setFirewallPolicy($firewallPolicy)
  {
    $this->firewallPolicy = $firewallPolicy;
  }
  
  public function getFirewallPolicy()
  {
    return $this->firewallPolicy;
  }
  
  public function setRulePriority($rulePriority)
  {
    $this->rulePriority = $rulePriority;
  }
  
  public function getRulePriority()
  {
    return $this->rulePriority;
  }
  
  public function setSecurityPolicy($securityPolicy)
  {
    $this->securityPolicy = $securityPolicy;
  }
  
  public function getSecurityPolicy()
  {
    return $this->securityPolicy;
  }
}


class_alias(ListAddressGroupReferencesResponseAddressGroupReference::class, 'Google_Service_NetworkSecurity_ListAddressGroupReferencesResponseAddressGroupReference');
