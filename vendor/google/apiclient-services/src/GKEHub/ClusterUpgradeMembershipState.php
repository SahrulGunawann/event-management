<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeMembershipState extends \Google\Collection
{
  protected $collection_key = 'upgrades';
  protected $ignoredType = ClusterUpgradeIgnoredMembership::class;
  protected $ignoredDataType = '';
  protected $upgradesType = ClusterUpgradeMembershipGKEUpgradeState::class;
  protected $upgradesDataType = 'array';

  
  public function setIgnored(ClusterUpgradeIgnoredMembership $ignored)
  {
    $this->ignored = $ignored;
  }
  
  public function getIgnored()
  {
    return $this->ignored;
  }
  
  public function setUpgrades($upgrades)
  {
    $this->upgrades = $upgrades;
  }
  
  public function getUpgrades()
  {
    return $this->upgrades;
  }
}


class_alias(ClusterUpgradeMembershipState::class, 'Google_Service_GKEHub_ClusterUpgradeMembershipState');
