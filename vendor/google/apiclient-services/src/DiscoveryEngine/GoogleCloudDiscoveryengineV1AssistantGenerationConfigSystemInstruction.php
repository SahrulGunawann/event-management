<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantGenerationConfigSystemInstruction extends \Google\Model
{
  
  public $additionalSystemInstruction;

  
  public function setAdditionalSystemInstruction($additionalSystemInstruction)
  {
    $this->additionalSystemInstruction = $additionalSystemInstruction;
  }
  
  public function getAdditionalSystemInstruction()
  {
    return $this->additionalSystemInstruction;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantGenerationConfigSystemInstruction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantGenerationConfigSystemInstruction');
