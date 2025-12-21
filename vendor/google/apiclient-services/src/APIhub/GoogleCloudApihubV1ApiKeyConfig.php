<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApiKeyConfig extends \Google\Model
{
  
  public const HTTP_ELEMENT_LOCATION_HTTP_ELEMENT_LOCATION_UNSPECIFIED = 'HTTP_ELEMENT_LOCATION_UNSPECIFIED';
  
  public const HTTP_ELEMENT_LOCATION_QUERY = 'QUERY';
  
  public const HTTP_ELEMENT_LOCATION_HEADER = 'HEADER';
  
  public const HTTP_ELEMENT_LOCATION_PATH = 'PATH';
  
  public const HTTP_ELEMENT_LOCATION_BODY = 'BODY';
  
  public const HTTP_ELEMENT_LOCATION_COOKIE = 'COOKIE';
  protected $apiKeyType = GoogleCloudApihubV1Secret::class;
  protected $apiKeyDataType = '';
  
  public $httpElementLocation;
  
  public $name;

  
  public function setApiKey(GoogleCloudApihubV1Secret $apiKey)
  {
    $this->apiKey = $apiKey;
  }
  
  public function getApiKey()
  {
    return $this->apiKey;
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


class_alias(GoogleCloudApihubV1ApiKeyConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApiKeyConfig');
