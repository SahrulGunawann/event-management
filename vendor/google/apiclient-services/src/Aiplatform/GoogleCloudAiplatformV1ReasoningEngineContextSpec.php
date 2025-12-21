<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineContextSpec extends \Google\Model
{
  protected $memoryBankConfigType = GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfig::class;
  protected $memoryBankConfigDataType = '';

  
  public function setMemoryBankConfig(GoogleCloudAiplatformV1ReasoningEngineContextSpecMemoryBankConfig $memoryBankConfig)
  {
    $this->memoryBankConfig = $memoryBankConfig;
  }
  
  public function getMemoryBankConfig()
  {
    return $this->memoryBankConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineContextSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineContextSpec');
