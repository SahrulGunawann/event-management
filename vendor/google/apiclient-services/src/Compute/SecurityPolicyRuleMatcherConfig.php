<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleMatcherConfig extends \Google\Collection
{
  protected $collection_key = 'srcIpRanges';
  
  public $srcIpRanges;

  
  public function setSrcIpRanges($srcIpRanges)
  {
    $this->srcIpRanges = $srcIpRanges;
  }
  
  public function getSrcIpRanges()
  {
    return $this->srcIpRanges;
  }
}


class_alias(SecurityPolicyRuleMatcherConfig::class, 'Google_Service_Compute_SecurityPolicyRuleMatcherConfig');
