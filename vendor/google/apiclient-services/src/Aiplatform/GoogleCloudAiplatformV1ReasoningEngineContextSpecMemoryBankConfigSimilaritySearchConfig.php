<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigSimilaritySearchConfig extends \Google\Model
{
  
  public $embeddingModel;

  
  public function setEmbeddingModel($embeddingModel)
  {
    $this->embeddingModel = $embeddingModel;
  }
  
  public function getEmbeddingModel()
  {
    return $this->embeddingModel;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigSimilaritySearchConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigSimilaritySearchConfig');
