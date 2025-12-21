<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantGenerationConfig extends \Google\Collection
{
  protected $collection_key = 'allowedModelIds';
  
  public $allowedModelIds;
  
  public $defaultLanguage;
  
  public $defaultModelId;
  protected $systemInstructionType = GoogleCloudDiscoveryengineV1AssistantGenerationConfigSystemInstruction::class;
  protected $systemInstructionDataType = '';

  
  public function setAllowedModelIds($allowedModelIds)
  {
    $this->allowedModelIds = $allowedModelIds;
  }
  
  public function getAllowedModelIds()
  {
    return $this->allowedModelIds;
  }
  
  public function setDefaultLanguage($defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
  }
  
  public function setDefaultModelId($defaultModelId)
  {
    $this->defaultModelId = $defaultModelId;
  }
  
  public function getDefaultModelId()
  {
    return $this->defaultModelId;
  }
  
  public function setSystemInstruction(GoogleCloudDiscoveryengineV1AssistantGenerationConfigSystemInstruction $systemInstruction)
  {
    $this->systemInstruction = $systemInstruction;
  }
  
  public function getSystemInstruction()
  {
    return $this->systemInstruction;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantGenerationConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantGenerationConfig');
