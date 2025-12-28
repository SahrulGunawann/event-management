<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolConfig extends \Google\Model
{
  protected $functionCallingConfigType = GoogleCloudAiplatformV1FunctionCallingConfig::class;
  protected $functionCallingConfigDataType = '';
  protected $retrievalConfigType = GoogleCloudAiplatformV1RetrievalConfig::class;
  protected $retrievalConfigDataType = '';

  
  public function setFunctionCallingConfig(GoogleCloudAiplatformV1FunctionCallingConfig $functionCallingConfig)
  {
    $this->functionCallingConfig = $functionCallingConfig;
  }
  
  public function getFunctionCallingConfig()
  {
    return $this->functionCallingConfig;
  }
  
  public function setRetrievalConfig(GoogleCloudAiplatformV1RetrievalConfig $retrievalConfig)
  {
    $this->retrievalConfig = $retrievalConfig;
  }
  
  public function getRetrievalConfig()
  {
    return $this->retrievalConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ToolConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolConfig');
