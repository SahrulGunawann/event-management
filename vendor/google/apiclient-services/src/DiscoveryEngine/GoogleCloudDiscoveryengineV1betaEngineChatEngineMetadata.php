<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaEngineChatEngineMetadata extends \Google\Model
{
  
  public $dialogflowAgent;

  
  public function setDialogflowAgent($dialogflowAgent)
  {
    $this->dialogflowAgent = $dialogflowAgent;
  }
  
  public function getDialogflowAgent()
  {
    return $this->dialogflowAgent;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaEngineChatEngineMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaEngineChatEngineMetadata');
