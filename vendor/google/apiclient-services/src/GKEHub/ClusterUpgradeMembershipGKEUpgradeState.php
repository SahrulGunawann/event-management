<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeMembershipGKEUpgradeState extends \Google\Model
{
  protected $statusType = ClusterUpgradeUpgradeStatus::class;
  protected $statusDataType = '';
  protected $upgradeType = ClusterUpgradeGKEUpgrade::class;
  protected $upgradeDataType = '';

  
  public function setStatus(ClusterUpgradeUpgradeStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(ClusterUpgradeMembershipGKEUpgradeState::class, 'Google_Service_GKEHub_ClusterUpgradeMembershipGKEUpgradeState');
