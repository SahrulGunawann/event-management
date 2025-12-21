<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ConstraintListConstraint extends \Google\Model
{
  
  public $supportsIn;
  
  public $supportsUnder;

  
  public function setSupportsIn($supportsIn)
  {
    $this->supportsIn = $supportsIn;
  }
  
  public function getSupportsIn()
  {
    return $this->supportsIn;
  }
  
  public function setSupportsUnder($supportsUnder)
  {
    $this->supportsUnder = $supportsUnder;
  }
  
  public function getSupportsUnder()
  {
    return $this->supportsUnder;
  }
}


class_alias(GoogleCloudOrgpolicyV2ConstraintListConstraint::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ConstraintListConstraint');
