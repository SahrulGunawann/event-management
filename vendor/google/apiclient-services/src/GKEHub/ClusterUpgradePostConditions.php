<?php


namespace Google\Service\GKEHub;

class ClusterUpgradePostConditions extends \Google\Model
{
  
  public $soaking;

  
  public function setSoaking($soaking)
  {
    $this->soaking = $soaking;
  }
  
  public function getSoaking()
  {
    return $this->soaking;
  }
}


class_alias(ClusterUpgradePostConditions::class, 'Google_Service_GKEHub_ClusterUpgradePostConditions');
