<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeGKEUpgradeOverride extends \Google\Model
{
  protected $postConditionsType = ClusterUpgradePostConditions::class;
  protected $postConditionsDataType = '';
  protected $upgradeType = ClusterUpgradeGKEUpgrade::class;
  protected $upgradeDataType = '';

  
  public function setPostConditions(ClusterUpgradePostConditions $postConditions)
  {
    $this->postConditions = $postConditions;
  }
  
  public function getPostConditions()
  {
    return $this->postConditions;
  }
  
  public function setUpgrade(ClusterUpgradeGKEUpgrade $upgrade)
  {
    $this->upgrade = $upgrade;
  }
  
  public function getUpgrade()
  {
    return $this->upgrade;
  }
}


class_alias(ClusterUpgradeGKEUpgradeOverride::class, 'Google_Service_GKEHub_ClusterUpgradeGKEUpgradeOverride');
