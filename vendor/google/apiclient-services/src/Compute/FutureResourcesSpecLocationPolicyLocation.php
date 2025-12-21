<?php


namespace Google\Service\Compute;

class FutureResourcesSpecLocationPolicyLocation extends \Google\Model
{
  
  public const PREFERENCE_ALLOW = 'ALLOW';
  
  public const PREFERENCE_DENY = 'DENY';
  
  public const PREFERENCE_PREFERENCE_UNSPECIFIED = 'PREFERENCE_UNSPECIFIED';
  
  public $preference;

  
  public function setPreference($preference)
  {
    $this->preference = $preference;
  }
  
  public function getPreference()
  {
    return $this->preference;
  }
}


class_alias(FutureResourcesSpecLocationPolicyLocation::class, 'Google_Service_Compute_FutureResourcesSpecLocationPolicyLocation');
