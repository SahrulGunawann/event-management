<?php


namespace Google\Service\Compute;

class SecurityPolicyAdaptiveProtectionConfig extends \Google\Model
{
  protected $layer7DdosDefenseConfigType = SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfig::class;
  protected $layer7DdosDefenseConfigDataType = '';

  
  public function setLayer7DdosDefenseConfig(SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfig $layer7DdosDefenseConfig)
  {
    $this->layer7DdosDefenseConfig = $layer7DdosDefenseConfig;
  }
  
  public function getLayer7DdosDefenseConfig()
  {
    return $this->layer7DdosDefenseConfig;
  }
}


class_alias(SecurityPolicyAdaptiveProtectionConfig::class, 'Google_Service_Compute_SecurityPolicyAdaptiveProtectionConfig');
