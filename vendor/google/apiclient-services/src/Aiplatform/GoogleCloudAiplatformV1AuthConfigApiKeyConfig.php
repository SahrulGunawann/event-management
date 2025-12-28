<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AuthConfigApiKeyConfig extends \Google\Model
{
  public const HTTP_ELEMENT_LOCATION_HTTP_IN_UNSPECIFIED = 'HTTP_IN_UNSPECIFIED';
  
  public const HTTP_ELEMENT_LOCATION_HTTP_IN_QUERY = 'HTTP_IN_QUERY';
  
  public const HTTP_ELEMENT_LOCATION_HTTP_IN_HEADER = 'HTTP_IN_HEADER';
  
  public const HTTP_ELEMENT_LOCATION_HTTP_IN_PATH = 'HTTP_IN_PATH';
  
  public const HTTP_ELEMENT_LOCATION_HTTP_IN_BODY = 'HTTP_IN_BODY';
  
  public const HTTP_ELEMENT_LOCATION_HTTP_IN_COOKIE = 'HTTP_IN_COOKIE';
  
  public $apiKeySecret;
  
  public $apiKeyString;
  
  public $httpElementLocation;
  
  public $name;

  
  public function setApiKeySecret($apiKeySecret)
  {
    $this->apiKeySecret = $apiKeySecret;
  }
  
  public function getApiKeySecret()
  {
    return $this->apiKeySecret;
  }
  
  public function setApiKeyString($apiKeyString)
  {
    $this->apiKeyString = $apiKeyString;
  }
  
  public function getApiKeyString()
  {
    return $this->apiKeyString;
  }
  
  public function setHttpElementLocation($httpElementLocation)
  {
    $this->httpElementLocation = $httpElementLocation;
  }
  
  public function getHttpElementLocation()
  {
    return $this->httpElementLocation;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudAiplatformV1AuthConfigApiKeyConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AuthConfigApiKeyConfig');
