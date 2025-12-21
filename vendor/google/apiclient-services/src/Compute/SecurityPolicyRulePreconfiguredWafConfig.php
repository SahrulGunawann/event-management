<?php


namespace Google\Service\Compute;

class SecurityPolicyRulePreconfiguredWafConfig extends \Google\Collection
{
  protected $collection_key = 'exclusions';
  protected $exclusionsType = SecurityPolicyRulePreconfiguredWafConfigExclusion::class;
  protected $exclusionsDataType = 'array';

  
  public function setExclusions($exclusions)
  {
    $this->exclusions = $exclusions;
  }
  
  public function getExclusions()
  {
    return $this->exclusions;
  }
}


class_alias(SecurityPolicyRulePreconfiguredWafConfig::class, 'Google_Service_Compute_SecurityPolicyRulePreconfiguredWafConfig');
