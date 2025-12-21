<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1EngineChatEngineMetadata extends \Google\Model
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


class_alias(GoogleCloudDiscoveryengineV1EngineChatEngineMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1EngineChatEngineMetadata');
