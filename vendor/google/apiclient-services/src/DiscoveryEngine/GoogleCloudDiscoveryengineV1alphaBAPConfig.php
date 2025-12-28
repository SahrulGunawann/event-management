<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaBAPConfig extends \Google\Collection
{
  protected $collection_key = 'supportedConnectorModes';
  
  public $enabledActions;
  
  public $supportedConnectorModes;

  
  public function setEnabledActions($enabledActions)
  {
    $this->enabledActions = $enabledActions;
  }
  
  public function getEnabledActions()
  {
    return $this->enabledActions;
  }
  
  public function setSupportedConnectorModes($supportedConnectorModes)
  {
    $this->supportedConnectorModes = $supportedConnectorModes;
  }
  
  public function getSupportedConnectorModes()
  {
    return $this->supportedConnectorModes;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaBAPConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaBAPConfig');
