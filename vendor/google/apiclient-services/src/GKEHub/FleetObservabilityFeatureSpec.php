<?php


namespace Google\Service\GKEHub;

class FleetObservabilityFeatureSpec extends \Google\Model
{
  protected $loggingConfigType = FleetObservabilityLoggingConfig::class;
  protected $loggingConfigDataType = '';

  
  public function setLoggingConfig(FleetObservabilityLoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
}


class_alias(FleetObservabilityFeatureSpec::class, 'Google_Service_GKEHub_FleetObservabilityFeatureSpec');
