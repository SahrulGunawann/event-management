<?php


namespace Google\Service\Bigquery;

class PrivacyPolicy extends \Google\Model
{
  protected $aggregationThresholdPolicyType = AggregationThresholdPolicy::class;
  protected $aggregationThresholdPolicyDataType = '';
  protected $differentialPrivacyPolicyType = DifferentialPrivacyPolicy::class;
  protected $differentialPrivacyPolicyDataType = '';
  protected $joinRestrictionPolicyType = JoinRestrictionPolicy::class;
  protected $joinRestrictionPolicyDataType = '';

  
  public function setAggregationThresholdPolicy(AggregationThresholdPolicy $aggregationThresholdPolicy)
  {
    $this->aggregationThresholdPolicy = $aggregationThresholdPolicy;
  }
  
  public function getAggregationThresholdPolicy()
  {
    return $this->aggregationThresholdPolicy;
  }
  
  public function setDifferentialPrivacyPolicy(DifferentialPrivacyPolicy $differentialPrivacyPolicy)
  {
    $this->differentialPrivacyPolicy = $differentialPrivacyPolicy;
  }
  
  public function getDifferentialPrivacyPolicy()
  {
    return $this->differentialPrivacyPolicy;
  }
  
  public function setJoinRestrictionPolicy(JoinRestrictionPolicy $joinRestrictionPolicy)
  {
    $this->joinRestrictionPolicy = $joinRestrictionPolicy;
  }
  
  public function getJoinRestrictionPolicy()
  {
    return $this->joinRestrictionPolicy;
  }
}


class_alias(PrivacyPolicy::class, 'Google_Service_Bigquery_PrivacyPolicy');
