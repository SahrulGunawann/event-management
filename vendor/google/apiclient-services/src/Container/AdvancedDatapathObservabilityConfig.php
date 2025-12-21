<?php


namespace Google\Service\Container;

class AdvancedDatapathObservabilityConfig extends \Google\Model
{
  
  public const RELAY_MODE_RELAY_MODE_UNSPECIFIED = 'RELAY_MODE_UNSPECIFIED';
  
  public const RELAY_MODE_DISABLED = 'DISABLED';
  
  public const RELAY_MODE_INTERNAL_VPC_LB = 'INTERNAL_VPC_LB';
  
  public const RELAY_MODE_EXTERNAL_LB = 'EXTERNAL_LB';
  
  public $enableMetrics;
  
  public $enableRelay;
  
  public $relayMode;

  
  public function setEnableMetrics($enableMetrics)
  {
    $this->enableMetrics = $enableMetrics;
  }
  
  public function getEnableMetrics()
  {
    return $this->enableMetrics;
  }
  
  public function setEnableRelay($enableRelay)
  {
    $this->enableRelay = $enableRelay;
  }
  
  public function getEnableRelay()
  {
    return $this->enableRelay;
  }
  
  public function setRelayMode($relayMode)
  {
    $this->relayMode = $relayMode;
  }
  
  public function getRelayMode()
  {
    return $this->relayMode;
  }
}


class_alias(AdvancedDatapathObservabilityConfig::class, 'Google_Service_Container_AdvancedDatapathObservabilityConfig');
