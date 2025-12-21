<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ApiAuthApiKeyConfig extends \Google\Model
{
  
  public $apiKeySecretVersion;
  
  public $apiKeyString;

  
  public function setApiKeySecretVersion($apiKeySecretVersion)
  {
    $this->apiKeySecretVersion = $apiKeySecretVersion;
  }
  
  public function getApiKeySecretVersion()
  {
    return $this->apiKeySecretVersion;
  }
  
  public function setApiKeyString($apiKeyString)
  {
    $this->apiKeyString = $apiKeyString;
  }
  
  public function getApiKeyString()
  {
    return $this->apiKeyString;
  }
}


class_alias(GoogleCloudAiplatformV1ApiAuthApiKeyConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ApiAuthApiKeyConfig');
