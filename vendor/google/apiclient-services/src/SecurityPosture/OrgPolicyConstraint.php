<?php


namespace Google\Service\SecurityPosture;

class OrgPolicyConstraint extends \Google\Collection
{
  protected $collection_key = 'policyRules';
  
  public $cannedConstraintId;
  protected $policyRulesType = GoogleCloudSecuritypostureV1PolicyRule::class;
  protected $policyRulesDataType = 'array';

  
  public function setCannedConstraintId($cannedConstraintId)
  {
    $this->cannedConstraintId = $cannedConstraintId;
  }
  
  public function getCannedConstraintId()
  {
    return $this->cannedConstraintId;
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


class_alias(OrgPolicyConstraint::class, 'Google_Service_SecurityPosture_OrgPolicyConstraint');
