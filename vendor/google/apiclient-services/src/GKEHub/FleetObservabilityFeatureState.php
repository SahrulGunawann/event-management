<?php


namespace Google\Service\GKEHub;

class FleetObservabilityFeatureState extends \Google\Model
{
  protected $loggingType = FleetObservabilityFleetObservabilityLoggingState::class;
  protected $loggingDataType = '';
  protected $monitoringType = FleetObservabilityFleetObservabilityMonitoringState::class;
  protected $monitoringDataType = '';

  
  public function setLogging(FleetObservabilityFleetObservabilityLoggingState $logging)
  {
    $this->logging = $logging;
  }
  
  public function getLogging()
  {
    return $this->logging;
  }
  
  public function setMonitoring(FleetObservabilityFleetObservabilityMonitoringState $monitoring)
  {
    $this->monitoring = $monitoring;
  }
  
  public function getMonitoring()
  {
    return $this->monitoring;
  }
}


class_alias(FleetObservabilityFeatureState::class, 'Google_Service_GKEHub_FleetObservabilityFeatureState');
