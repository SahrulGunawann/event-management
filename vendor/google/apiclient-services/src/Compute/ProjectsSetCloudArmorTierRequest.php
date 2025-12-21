<?php


namespace Google\Service\Compute;

class ProjectsSetCloudArmorTierRequest extends \Google\Model
{
  
  public const CLOUD_ARMOR_TIER_CA_ENTERPRISE_ANNUAL = 'CA_ENTERPRISE_ANNUAL';
  
  public const CLOUD_ARMOR_TIER_CA_ENTERPRISE_PAYGO = 'CA_ENTERPRISE_PAYGO';
  
  public const CLOUD_ARMOR_TIER_CA_STANDARD = 'CA_STANDARD';
  
  public $cloudArmorTier;

  
  public function setCloudArmorTier($cloudArmorTier)
  {
    $this->cloudArmorTier = $cloudArmorTier;
  }
  
  public function getCloudArmorTier()
  {
    return $this->cloudArmorTier;
  }
}


class_alias(ProjectsSetCloudArmorTierRequest::class, 'Google_Service_Compute_ProjectsSetCloudArmorTierRequest');
