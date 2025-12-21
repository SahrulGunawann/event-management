<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1betaOrgPolicyOverlayPolicyOverlay extends \Google\Model
{
  protected $policyType = GoogleCloudOrgpolicyV2Policy::class;
  protected $policyDataType = '';
  
  public $policyParent;

  
  public function setPolicy(GoogleCloudOrgpolicyV2Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setPolicyParent($policyParent)
  {
    $this->policyParent = $policyParent;
  }
  
  public function getPolicyParent()
  {
    return $this->policyParent;
  }
}


class_alias(GoogleCloudPolicysimulatorV1betaOrgPolicyOverlayPolicyOverlay::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1betaOrgPolicyOverlayPolicyOverlay');
