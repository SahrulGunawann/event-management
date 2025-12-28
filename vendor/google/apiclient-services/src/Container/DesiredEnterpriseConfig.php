<?php


namespace Google\Service\Container;

class DesiredEnterpriseConfig extends \Google\Model
{
  
  public const DESIRED_TIER_CLUSTER_TIER_UNSPECIFIED = 'CLUSTER_TIER_UNSPECIFIED';
  
  public const DESIRED_TIER_STANDARD = 'STANDARD';
  
  public const DESIRED_TIER_ENTERPRISE = 'ENTERPRISE';
  
  public $desiredTier;

  
  public function setDesiredTier($desiredTier)
  {
    $this->desiredTier = $desiredTier;
  }
  
  public function getDesiredTier()
  {
    return $this->desiredTier;
  }
}


class_alias(DesiredEnterpriseConfig::class, 'Google_Service_Container_DesiredEnterpriseConfig');
