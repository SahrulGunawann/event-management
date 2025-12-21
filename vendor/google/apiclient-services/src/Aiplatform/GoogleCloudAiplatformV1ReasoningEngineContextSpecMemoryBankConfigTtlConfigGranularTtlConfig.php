<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfigGranularTtlConfig extends \Google\Model
{
  
  public $createTtl;
  
  public $generateCreatedTtl;
  
  public $generateUpdatedTtl;

  
  public function setCreateTtl($createTtl)
  {
    $this->createTtl = $createTtl;
  }
  
  public function getCreateTtl()
  {
    return $this->createTtl;
  }
  
  public function setGenerateCreatedTtl($generateCreatedTtl)
  {
    $this->generateCreatedTtl = $generateCreatedTtl;
  }
  
  public function getGenerateCreatedTtl()
  {
    return $this->generateCreatedTtl;
  }
  
  public function setGenerateUpdatedTtl($generateUpdatedTtl)
  {
    $this->generateUpdatedTtl = $generateUpdatedTtl;
  }
  
  public function getGenerateUpdatedTtl()
  {
    return $this->generateUpdatedTtl;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfigGranularTtlConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfigGranularTtlConfig');
