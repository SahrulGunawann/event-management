<?php


namespace Google\Service\Compute;

class SecurityPoliciesWafConfig extends \Google\Model
{
  protected $wafRulesType = PreconfiguredWafSet::class;
  protected $wafRulesDataType = '';

  
  public function setWafRules(PreconfiguredWafSet $wafRules)
  {
    $this->wafRules = $wafRules;
  }
  
  public function getWafRules()
  {
    return $this->wafRules;
  }
}


class_alias(SecurityPoliciesWafConfig::class, 'Google_Service_Compute_SecurityPoliciesWafConfig');
