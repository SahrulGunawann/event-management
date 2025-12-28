<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeGKEUpgradeState extends \Google\Model
{
  
  public $stats;
  protected $statusType = ClusterUpgradeUpgradeStatus::class;
  protected $statusDataType = '';
  protected $upgradeType = ClusterUpgradeGKEUpgrade::class;
  protected $upgradeDataType = '';

  
  public function setStats($stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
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


class_alias(ClusterUpgradeGKEUpgradeState::class, 'Google_Service_GKEHub_ClusterUpgradeGKEUpgradeState');
