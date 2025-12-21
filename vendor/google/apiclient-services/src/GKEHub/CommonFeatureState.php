<?php


namespace Google\Service\GKEHub;

class CommonFeatureState extends \Google\Model
{
  protected $appdevexperienceType = AppDevExperienceFeatureState::class;
  protected $appdevexperienceDataType = '';
  protected $clusterupgradeType = ClusterUpgradeFleetState::class;
  protected $clusterupgradeDataType = '';
  protected $fleetobservabilityType = FleetObservabilityFeatureState::class;
  protected $fleetobservabilityDataType = '';
  protected $stateType = FeatureState::class;
  protected $stateDataType = '';

  
  public function setAppdevexperience(AppDevExperienceFeatureState $appdevexperience)
  {
    $this->appdevexperience = $appdevexperience;
  }
  
  public function getAppdevexperience()
  {
    return $this->appdevexperience;
  }
  
  public function setClusterupgrade(ClusterUpgradeFleetState $clusterupgrade)
  {
    $this->clusterupgrade = $clusterupgrade;
  }
  
  public function getClusterupgrade()
  {
    return $this->clusterupgrade;
  }
  
  public function setFleetobservability(FleetObservabilityFeatureState $fleetobservability)
  {
    $this->fleetobservability = $fleetobservability;
  }
  
  public function getFleetobservability()
  {
    return $this->fleetobservability;
  }
  
  public function setState(FeatureState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(CommonFeatureState::class, 'Google_Service_GKEHub_CommonFeatureState');
