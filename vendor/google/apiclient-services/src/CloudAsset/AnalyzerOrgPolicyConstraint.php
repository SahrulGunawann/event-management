<?php


namespace Google\Service\CloudAsset;

class AnalyzerOrgPolicyConstraint extends \Google\Model
{
  protected $customConstraintType = GoogleCloudAssetV1CustomConstraint::class;
  protected $customConstraintDataType = '';
  protected $googleDefinedConstraintType = GoogleCloudAssetV1Constraint::class;
  protected $googleDefinedConstraintDataType = '';

  
  public function setCustomConstraint(GoogleCloudAssetV1CustomConstraint $customConstraint)
  {
    $this->customConstraint = $customConstraint;
  }
  
  public function getCustomConstraint()
  {
    return $this->customConstraint;
  }
  
  public function setGoogleDefinedConstraint(GoogleCloudAssetV1Constraint $googleDefinedConstraint)
  {
    $this->googleDefinedConstraint = $googleDefinedConstraint;
  }
  
  public function getGoogleDefinedConstraint()
  {
    return $this->googleDefinedConstraint;
  }
}


class_alias(AnalyzerOrgPolicyConstraint::class, 'Google_Service_CloudAsset_AnalyzerOrgPolicyConstraint');
