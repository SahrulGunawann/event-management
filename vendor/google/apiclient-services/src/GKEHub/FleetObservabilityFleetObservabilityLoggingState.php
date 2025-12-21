<?php


namespace Google\Service\GKEHub;

class FleetObservabilityFleetObservabilityLoggingState extends \Google\Model
{
  protected $defaultLogType = FleetObservabilityFleetObservabilityBaseFeatureState::class;
  protected $defaultLogDataType = '';
  protected $scopeLogType = FleetObservabilityFleetObservabilityBaseFeatureState::class;
  protected $scopeLogDataType = '';

  
  public function setDefaultLog(FleetObservabilityFleetObservabilityBaseFeatureState $defaultLog)
  {
    $this->defaultLog = $defaultLog;
  }
  
  public function getDefaultLog()
  {
    return $this->defaultLog;
  }
  
  public function setScopeLog(FleetObservabilityFleetObservabilityBaseFeatureState $scopeLog)
  {
    $this->scopeLog = $scopeLog;
  }
  
  public function getScopeLog()
  {
    return $this->scopeLog;
  }
}


class_alias(FleetObservabilityFleetObservabilityLoggingState::class, 'Google_Service_GKEHub_FleetObservabilityFleetObservabilityLoggingState');
