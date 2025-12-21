<?php


namespace Google\Service\Compute;

class LocationPolicyLocation extends \Google\Model
{
  
  public const PREFERENCE_ALLOW = 'ALLOW';
  
  public const PREFERENCE_DENY = 'DENY';
  
  public const PREFERENCE_PREFERENCE_UNSPECIFIED = 'PREFERENCE_UNSPECIFIED';
  protected $constraintsType = LocationPolicyLocationConstraints::class;
  protected $constraintsDataType = '';
  
  public $preference;

  
  public function setConstraints(LocationPolicyLocationConstraints $constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
  public function setPreference($preference)
  {
    $this->preference = $preference;
  }
  
  public function getPreference()
  {
    return $this->preference;
  }
}


class_alias(LocationPolicyLocation::class, 'Google_Service_Compute_LocationPolicyLocation');
