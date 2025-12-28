<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1AuthConfig extends \Google\Model
{
  
  public const AUTH_TYPE_AUTH_TYPE_UNSPECIFIED = 'AUTH_TYPE_UNSPECIFIED';
  
  public const AUTH_TYPE_NO_AUTH = 'NO_AUTH';
  
  public const AUTH_TYPE_GOOGLE_SERVICE_ACCOUNT = 'GOOGLE_SERVICE_ACCOUNT';
  
  public const AUTH_TYPE_USER_PASSWORD = 'USER_PASSWORD';
  
  public const AUTH_TYPE_API_KEY = 'API_KEY';
  
  public const AUTH_TYPE_OAUTH2_CLIENT_CREDENTIALS = 'OAUTH2_CLIENT_CREDENTIALS';
  protected $apiKeyConfigType = GoogleCloudApihubV1ApiKeyConfig::class;
  protected $apiKeyConfigDataType = '';
  
  public $authType;
  protected $googleServiceAccountConfigType = GoogleCloudApihubV1GoogleServiceAccountConfig::class;
  protected $googleServiceAccountConfigDataType = '';
  protected $oauth2ClientCredentialsConfigType = GoogleCloudApihubV1Oauth2ClientCredentialsConfig::class;
  protected $oauth2ClientCredentialsConfigDataType = '';
  protected $userPasswordConfigType = GoogleCloudApihubV1UserPasswordConfig::class;
  protected $userPasswordConfigDataType = '';

  
  public function setApiKeyConfig(GoogleCloudApihubV1ApiKeyConfig $apiKeyConfig)
  {
    $this->apiKeyConfig = $apiKeyConfig;
  }
  
  public function getApiKeyConfig()
  {
    return $this->apiKeyConfig;
  }
  
  public function setAuthType($authType)
  {
    $this->authType = $authType;
  }
  
  public function getAuthType()
  {
    return $this->authType;
  }
  
  public function setGoogleServiceAccountConfig(GoogleCloudApihubV1GoogleServiceAccountConfig $googleServiceAccountConfig)
  {
    $this->googleServiceAccountConfig = $googleServiceAccountConfig;
  }
  
  public function getGoogleServiceAccountConfig()
  {
    return $this->googleServiceAccountConfig;
  }
  
  public function setOauth2ClientCredentialsConfig(GoogleCloudApihubV1Oauth2ClientCredentialsConfig $oauth2ClientCredentialsConfig)
  {
    $this->oauth2ClientCredentialsConfig = $oauth2ClientCredentialsConfig;
  }
  
  public function getOauth2ClientCredentialsConfig()
  {
    return $this->oauth2ClientCredentialsConfig;
  }
  
  public function setUserPasswordConfig(GoogleCloudApihubV1UserPasswordConfig $userPasswordConfig)
  {
    $this->userPasswordConfig = $userPasswordConfig;
  }
  
  public function getUserPasswordConfig()
  {
    return $this->userPasswordConfig;
  }
}


class_alias(GoogleCloudApihubV1AuthConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1AuthConfig');
