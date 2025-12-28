<?php


namespace Google\Service\Compute;

class SecurityPolicyDdosProtectionConfig extends \Google\Model
{
  public const DDOS_PROTECTION_ADVANCED = 'ADVANCED';
  public const DDOS_PROTECTION_ADVANCED_PREVIEW = 'ADVANCED_PREVIEW';
  public const DDOS_PROTECTION_STANDARD = 'STANDARD';
  
  public $ddosProtection;

  
  public function setDdosProtection($ddosProtection)
  {
    $this->ddosProtection = $ddosProtection;
  }
  
  public function getDdosProtection()
  {
    return $this->ddosProtection;
  }
}


class_alias(SecurityPolicyDdosProtectionConfig::class, 'Google_Service_Compute_SecurityPolicyDdosProtectionConfig');
