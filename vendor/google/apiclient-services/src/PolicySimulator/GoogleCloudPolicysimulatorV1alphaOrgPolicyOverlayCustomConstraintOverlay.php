<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1alphaOrgPolicyOverlayCustomConstraintOverlay extends \Google\Model
{
  protected $customConstraintType = GoogleCloudOrgpolicyV2CustomConstraint::class;
  protected $customConstraintDataType = '';
  
  public $customConstraintParent;

  
  public function setCustomConstraint(GoogleCloudOrgpolicyV2CustomConstraint $customConstraint)
  {
    $this->customConstraint = $customConstraint;
  }
  
  public function getCustomConstraint()
  {
    return $this->customConstraint;
  }
  
  public function setCustomConstraintParent($customConstraintParent)
  {
    $this->customConstraintParent = $customConstraintParent;
  }
  
  public function getCustomConstraintParent()
  {
    return $this->customConstraintParent;
  }
}


class_alias(GoogleCloudPolicysimulatorV1alphaOrgPolicyOverlayCustomConstraintOverlay::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1alphaOrgPolicyOverlayCustomConstraintOverlay');
