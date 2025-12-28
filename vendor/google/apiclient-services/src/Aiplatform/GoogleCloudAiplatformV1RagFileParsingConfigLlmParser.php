<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagFileParsingConfigLlmParser extends \Google\Model
{
  
  public $customParsingPrompt;
  
  public $maxParsingRequestsPerMin;
  
  public $modelName;

  
  public function setCustomParsingPrompt($customParsingPrompt)
  {
    $this->customParsingPrompt = $customParsingPrompt;
  }
  
  public function getCustomParsingPrompt()
  {
    return $this->customParsingPrompt;
  }
  
  public function setMaxParsingRequestsPerMin($maxParsingRequestsPerMin)
  {
    $this->maxParsingRequestsPerMin = $maxParsingRequestsPerMin;
  }
  
  public function getMaxParsingRequestsPerMin()
  {
    return $this->maxParsingRequestsPerMin;
  }
  
  public function setModelName($modelName)
  {
    $this->modelName = $modelName;
  }
  
  public function getModelName()
  {
    return $this->modelName;
  }
}


class_alias(GoogleCloudAiplatformV1RagFileParsingConfigLlmParser::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagFileParsingConfigLlmParser');
