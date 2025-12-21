<?php


namespace Google\Service\GKEHub;

class FleetObservabilityFleetObservabilityMonitoringState extends \Google\Model
{
  protected $stateType = FleetObservabilityFleetObservabilityBaseFeatureState::class;
  protected $stateDataType = '';

  
  public function setState(FleetObservabilityFleetObservabilityBaseFeatureState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(FleetObservabilityFleetObservabilityMonitoringState::class, 'Google_Service_GKEHub_FleetObservabilityFleetObservabilityMonitoringState');
