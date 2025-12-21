<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolAuthenticationApiKeyConfig extends \Google\Model
{
  
  public const REQUEST_LOCATION_REQUEST_LOCATION_UNSPECIFIED = 'REQUEST_LOCATION_UNSPECIFIED';
  
  public const REQUEST_LOCATION_HEADER = 'HEADER';
  
  public const REQUEST_LOCATION_QUERY_STRING = 'QUERY_STRING';
  
  public $apiKey;
  
  public $keyName;
  
  public $requestLocation;
  
  public $secretVersionForApiKey;

  
  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }
  
  public function getApiKey()
  {
    return $this->apiKey;
  }
  
  public function setKeyName($keyName)
  {
    $this->keyName = $keyName;
  }
  
  public function getKeyName()
  {
    return $this->keyName;
  }
  
  public function setRequestLocation($requestLocation)
  {
    $this->requestLocation = $requestLocation;
  }
  
  public function getRequestLocation()
  {
    return $this->requestLocation;
  }
  
  public function setSecretVersionForApiKey($secretVersionForApiKey)
  {
    $this->secretVersionForApiKey = $secretVersionForApiKey;
  }
  
  public function getSecretVersionForApiKey()
  {
    return $this->secretVersionForApiKey;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolAuthenticationApiKeyConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolAuthenticationApiKeyConfig');
