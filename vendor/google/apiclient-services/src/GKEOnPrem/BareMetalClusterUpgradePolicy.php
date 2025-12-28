<?php


namespace Google\Service\GKEOnPrem;

class BareMetalClusterUpgradePolicy extends \Google\Model
{
  
  public const POLICY_NODE_POOL_POLICY_UNSPECIFIED = 'NODE_POOL_POLICY_UNSPECIFIED';
  
  public const POLICY_SERIAL = 'SERIAL';
  
  public const POLICY_CONCURRENT = 'CONCURRENT';
  
  public $pause;
  
  public $policy;

  
  public function setPause($pause)
  {
    $this->pause = $pause;
  }
  
  public function getPause()
  {
    return $this->pause;
  }
  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(BareMetalClusterUpgradePolicy::class, 'Google_Service_GKEOnPrem_BareMetalClusterUpgradePolicy');
