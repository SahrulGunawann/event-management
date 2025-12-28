<?php


namespace Google\Service\GKEHub;

class FleetObservabilityLoggingConfig extends \Google\Model
{
  protected $defaultConfigType = FleetObservabilityRoutingConfig::class;
  protected $defaultConfigDataType = '';
  protected $fleetScopeLogsConfigType = FleetObservabilityRoutingConfig::class;
  protected $fleetScopeLogsConfigDataType = '';

  
  public function setDefaultConfig(FleetObservabilityRoutingConfig $defaultConfig)
  {
    $this->defaultConfig = $defaultConfig;
  }
  
  public function getDefaultConfig()
  {
    return $this->defaultConfig;
  }
  
  public function setFleetScopeLogsConfig(FleetObservabilityRoutingConfig $fleetScopeLogsConfig)
  {
    $this->fleetScopeLogsConfig = $fleetScopeLogsConfig;
  }
  
  public function getFleetScopeLogsConfig()
  {
    return $this->fleetScopeLogsConfig;
  }
}


class_alias(FleetObservabilityLoggingConfig::class, 'Google_Service_GKEHub_FleetObservabilityLoggingConfig');
