<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ReadPoolInstancesUpgradeStageStatus extends \Google\Model
{
  protected $upgradeStatsType = Stats::class;
  protected $upgradeStatsDataType = '';

  
  public function setUpgradeStats(Stats $upgradeStats)
  {
    $this->upgradeStats = $upgradeStats;
  }
  
  public function getUpgradeStats()
  {
    return $this->upgradeStats;
  }
}


class_alias(ReadPoolInstancesUpgradeStageStatus::class, 'Google_Service_CloudAlloyDBAdmin_ReadPoolInstancesUpgradeStageStatus');
