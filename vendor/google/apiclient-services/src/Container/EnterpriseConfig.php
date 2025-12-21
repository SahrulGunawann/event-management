<?php


namespace Google\Service\Container;

class EnterpriseConfig extends \Google\Model
{
  
  public const CLUSTER_TIER_CLUSTER_TIER_UNSPECIFIED = 'CLUSTER_TIER_UNSPECIFIED';
  
  public const CLUSTER_TIER_STANDARD = 'STANDARD';
  
  public const CLUSTER_TIER_ENTERPRISE = 'ENTERPRISE';
  
  public const DESIRED_TIER_CLUSTER_TIER_UNSPECIFIED = 'CLUSTER_TIER_UNSPECIFIED';
  
  public const DESIRED_TIER_STANDARD = 'STANDARD';
  
  public const DESIRED_TIER_ENTERPRISE = 'ENTERPRISE';
  
  public $clusterTier;
  
  public $desiredTier;

  
  public function setClusterTier($clusterTier)
  {
    $this->clusterTier = $clusterTier;
  }
  
  public function getClusterTier()
  {
    return $this->clusterTier;
  }
  
  public function setDesiredTier($desiredTier)
  {
    $this->desiredTier = $desiredTier;
  }
  
  public function getDesiredTier()
  {
    return $this->desiredTier;
  }
}


class_alias(EnterpriseConfig::class, 'Google_Service_Container_EnterpriseConfig');
