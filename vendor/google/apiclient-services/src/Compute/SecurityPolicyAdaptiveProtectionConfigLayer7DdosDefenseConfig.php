<?php


namespace Google\Service\Compute;

class SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfig extends \Google\Collection
{
  public const RULE_VISIBILITY_PREMIUM = 'PREMIUM';
  public const RULE_VISIBILITY_STANDARD = 'STANDARD';
  protected $collection_key = 'thresholdConfigs';
  
  public $enable;
  
  public $ruleVisibility;
  protected $thresholdConfigsType = SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfig::class;
  protected $thresholdConfigsDataType = 'array';

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
  
  public function setRuleVisibility($ruleVisibility)
  {
    $this->ruleVisibility = $ruleVisibility;
  }
  
  public function getRuleVisibility()
  {
    return $this->ruleVisibility;
  }
  
  public function setThresholdConfigs($thresholdConfigs)
  {
    $this->thresholdConfigs = $thresholdConfigs;
  }
  
  public function getThresholdConfigs()
  {
    return $this->thresholdConfigs;
  }
}


class_alias(SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfig::class, 'Google_Service_Compute_SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfig');
