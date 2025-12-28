<?php


namespace Google\Service\Compute;

class SecurityPolicyReference extends \Google\Model
{
  
  public $securityPolicy;

  
  public function setSecurityPolicy($securityPolicy)
  {
    $this->securityPolicy = $securityPolicy;
  }
  
  public function getSecurityPolicy()
  {
    return $this->securityPolicy;
  }
}


class_alias(SecurityPolicyReference::class, 'Google_Service_Compute_SecurityPolicyReference');
