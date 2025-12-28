<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfig extends \Google\Model
{
  
  public $defaultTtl;
  protected $granularTtlConfigType = GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfigGranularTtlConfig::class;
  protected $granularTtlConfigDataType = '';
  
  public $memoryRevisionDefaultTtl;

  
  public function setDefaultTtl($defaultTtl)
  {
    $this->defaultTtl = $defaultTtl;
  }
  
  public function getDefaultTtl()
  {
    return $this->defaultTtl;
  }
  
  public function setGranularTtlConfig(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfigGranularTtlConfig $granularTtlConfig)
  {
    $this->granularTtlConfig = $granularTtlConfig;
  }
  
  public function getGranularTtlConfig()
  {
    return $this->granularTtlConfig;
  }
  
  public function setMemoryRevisionDefaultTtl($memoryRevisionDefaultTtl)
  {
    $this->memoryRevisionDefaultTtl = $memoryRevisionDefaultTtl;
  }
  
  public function getMemoryRevisionDefaultTtl()
  {
    return $this->memoryRevisionDefaultTtl;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfigTtlConfig');
