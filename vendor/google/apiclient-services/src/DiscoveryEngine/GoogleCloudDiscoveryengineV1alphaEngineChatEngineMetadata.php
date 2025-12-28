<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata extends \Google\Model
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


class_alias(GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata');
