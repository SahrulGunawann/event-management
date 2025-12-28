<?php


namespace Google\Service\SecurityPosture;

class OrgPolicyConstraintCustom extends \Google\Collection
{
  protected $collection_key = 'policyRules';
  protected $customConstraintType = GoogleCloudSecuritypostureV1CustomConstraint::class;
  protected $customConstraintDataType = '';
  protected $policyRulesType = GoogleCloudSecuritypostureV1PolicyRule::class;
  protected $policyRulesDataType = 'array';

  
  public function setCustomConstraint(GoogleCloudSecuritypostureV1CustomConstraint $customConstraint)
  {
    $this->customConstraint = $customConstraint;
  }
  
  public function getCustomConstraint()
  {
    return $this->customConstraint;
  }
  
  public function setPolicyRules($policyRules)
  {
    $this->policyRules = $policyRules;
  }
  
  public function getPolicyRules()
  {
    return $this->policyRules;
  }
}


class_alias(OrgPolicyConstraintCustom::class, 'Google_Service_SecurityPosture_OrgPolicyConstraintCustom');
