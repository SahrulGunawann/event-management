<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfig extends \Google\Collection
{
  protected $collection_key = 'customizationConfigs';
  protected $customizationConfigsType = GoogleCloudAiplatformV1MemoryBankCustomizationConfig::class;
  protected $customizationConfigsDataType = 'array';
  
  public $disableMemoryRevisions;
  protected $generationConfigType = GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigGenerationConfig::class;
  protected $generationConfigDataType = '';
  protected $similaritySearchConfigType = GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigSimilaritySearchConfig::class;
  protected $similaritySearchConfigDataType = '';
  protected $ttlConfigType = GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfig::class;
  protected $ttlConfigDataType = '';

  
  public function setCustomizationConfigs($customizationConfigs)
  {
    $this->customizationConfigs = $customizationConfigs;
  }
  
  public function getCustomizationConfigs()
  {
    return $this->customizationConfigs;
  }
  
  public function setDisableMemoryRevisions($disableMemoryRevisions)
  {
    $this->disableMemoryRevisions = $disableMemoryRevisions;
  }
  
  public function getDisableMemoryRevisions()
  {
    return $this->disableMemoryRevisions;
  }
  
  public function setGenerationConfig(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigGenerationConfig $generationConfig)
  {
    $this->generationConfig = $generationConfig;
  }
  
  public function getGenerationConfig()
  {
    return $this->generationConfig;
  }
  
  public function setSimilaritySearchConfig(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigSimilaritySearchConfig $similaritySearchConfig)
  {
    $this->similaritySearchConfig = $similaritySearchConfig;
  }
  
  public function getSimilaritySearchConfig()
  {
    return $this->similaritySearchConfig;
  }
  
  public function setTtlConfig(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfig $ttlConfig)
  {
    $this->ttlConfig = $ttlConfig;
  }
  
  public function getTtlConfig()
  {
    return $this->ttlConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfig');
