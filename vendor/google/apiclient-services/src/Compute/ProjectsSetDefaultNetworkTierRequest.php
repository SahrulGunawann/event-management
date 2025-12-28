<?php


namespace Google\Service\Compute;

class ProjectsSetDefaultNetworkTierRequest extends \Google\Model
{
  
  public const NETWORK_TIER_FIXED_STANDARD = 'FIXED_STANDARD';
  
  public const NETWORK_TIER_PREMIUM = 'PREMIUM';
  
  public const NETWORK_TIER_STANDARD = 'STANDARD';
  
  public const NETWORK_TIER_STANDARD_OVERRIDES_FIXED_STANDARD = 'STANDARD_OVERRIDES_FIXED_STANDARD';
  
  public $networkTier;

  
  public function setNetworkTier($networkTier)
  {
    $this->networkTier = $networkTier;
  }
  
  public function getNetworkTier()
  {
    return $this->networkTier;
  }
}


class_alias(ProjectsSetDefaultNetworkTierRequest::class, 'Google_Service_Compute_ProjectsSetDefaultNetworkTierRequest');
