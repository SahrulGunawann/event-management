<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaEngineChatEngineConfig extends \Google\Model
{
  protected $agentCreationConfigType = GoogleCloudDiscoveryengineV1betaEngineChatEngineConfigAgentCreationConfig::class;
  protected $agentCreationConfigDataType = '';
  
  public $allowCrossRegion;
  
  public $dialogflowAgentToLink;

  
  public function setAgentCreationConfig(GoogleCloudDiscoveryengineV1betaEngineChatEngineConfigAgentCreationConfig $agentCreationConfig)
  {
    $this->agentCreationConfig = $agentCreationConfig;
  }
  
  public function getAgentCreationConfig()
  {
    return $this->agentCreationConfig;
  }
  
  public function setAllowCrossRegion($allowCrossRegion)
  {
    $this->allowCrossRegion = $allowCrossRegion;
  }
  
  public function getAllowCrossRegion()
  {
    return $this->allowCrossRegion;
  }
  
  public function setDialogflowAgentToLink($dialogflowAgentToLink)
  {
    $this->dialogflowAgentToLink = $dialogflowAgentToLink;
  }
  
  public function getDialogflowAgentToLink()
  {
    return $this->dialogflowAgentToLink;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaEngineChatEngineConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaEngineChatEngineConfig');
