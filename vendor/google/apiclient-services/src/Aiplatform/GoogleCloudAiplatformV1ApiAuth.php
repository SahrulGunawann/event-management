<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ApiAuth extends \Google\Model
{
  protected $apiKeyConfigType = GoogleCloudAiplatformV1ApiAuthApiKeyConfig::class;
  protected $apiKeyConfigDataType = '';

  
  public function setApiKeyConfig(GoogleCloudAiplatformV1ApiAuthApiKeyConfig $apiKeyConfig)
  {
    $this->apiKeyConfig = $apiKeyConfig;
  }
  
  public function getApiKeyConfig()
  {
    return $this->apiKeyConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ApiAuth::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ApiAuth');
