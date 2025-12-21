<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeGKEUpgradeFeatureState extends \Google\Collection
{
  protected $collection_key = 'upgradeState';
  protected $conditionsType = ClusterUpgradeGKEUpgradeFeatureCondition::class;
  protected $conditionsDataType = 'array';
  protected $upgradeStateType = ClusterUpgradeGKEUpgradeState::class;
  protected $upgradeStateDataType = 'array';

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setUpgradeState($upgradeState)
  {
    $this->upgradeState = $upgradeState;
  }
  
  public function getUpgradeState()
  {
    return $this->upgradeState;
  }
}


class_alias(ClusterUpgradeGKEUpgradeFeatureState::class, 'Google_Service_GKEHub_ClusterUpgradeGKEUpgradeFeatureState');
