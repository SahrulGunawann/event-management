<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagFileParsingConfigLayoutParser extends \Google\Model
{
  
  public $maxParsingRequestsPerMin;
  
  public $processorName;

  
  public function setMaxParsingRequestsPerMin($maxParsingRequestsPerMin)
  {
    $this->maxParsingRequestsPerMin = $maxParsingRequestsPerMin;
  }
  
  public function getMaxParsingRequestsPerMin()
  {
    return $this->maxParsingRequestsPerMin;
  }
  
  public function setProcessorName($processorName)
  {
    $this->processorName = $processorName;
  }
  
  public function getProcessorName()
  {
    return $this->processorName;
  }
}


class_alias(GoogleCloudAiplatformV1RagFileParsingConfigLayoutParser::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagFileParsingConfigLayoutParser');
