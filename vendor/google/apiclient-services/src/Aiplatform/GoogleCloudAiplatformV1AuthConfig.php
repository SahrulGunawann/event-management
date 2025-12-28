<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AuthConfig extends \Google\Model
{
  public const AUTH_TYPE_AUTH_TYPE_UNSPECIFIED = 'AUTH_TYPE_UNSPECIFIED';
  
  public const AUTH_TYPE_NO_AUTH = 'NO_AUTH';
  
  public const AUTH_TYPE_API_KEY_AUTH = 'API_KEY_AUTH';
  
  public const AUTH_TYPE_HTTP_BASIC_AUTH = 'HTTP_BASIC_AUTH';
  
  public const AUTH_TYPE_GOOGLE_SERVICE_ACCOUNT_AUTH = 'GOOGLE_SERVICE_ACCOUNT_AUTH';
  
  public const AUTH_TYPE_OAUTH = 'OAUTH';
  
  public const AUTH_TYPE_OIDC_AUTH = 'OIDC_AUTH';
  protected $apiKeyConfigType = GoogleCloudAiplatformV1AuthConfigApiKeyConfig::class;
  protected $apiKeyConfigDataType = '';
  
  public $authType;
  protected $googleServiceAccountConfigType = GoogleCloudAiplatformV1AuthConfigGoogleServiceAccountConfig::class;
  protected $googleServiceAccountConfigDataType = '';
  protected $httpBasicAuthConfigType = GoogleCloudAiplatformV1AuthConfigHttpBasicAuthConfig::class;
  protected $httpBasicAuthConfigDataType = '';
  protected $oauthConfigType = GoogleCloudAiplatformV1AuthConfigOauthConfig::class;
  protected $oauthConfigDataType = '';
  protected $oidcConfigType = GoogleCloudAiplatformV1AuthConfigOidcConfig::class;
  protected $oidcConfigDataType = '';

  
  public function setApiKeyConfig(GoogleCloudAiplatformV1AuthConfigApiKeyConfig $apiKeyConfig)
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
  
  public function setGoogleServiceAccountConfig(GoogleCloudAiplatformV1AuthConfigGoogleServiceAccountConfig $googleServiceAccountConfig)
  {
    $this->googleServiceAccountConfig = $googleServiceAccountConfig;
  }
  
  public function getGoogleServiceAccountConfig()
  {
    return $this->googleServiceAccountConfig;
  }
  
  public function setHttpBasicAuthConfig(GoogleCloudAiplatformV1AuthConfigHttpBasicAuthConfig $httpBasicAuthConfig)
  {
    $this->httpBasicAuthConfig = $httpBasicAuthConfig;
  }
  
  public function getHttpBasicAuthConfig()
  {
    return $this->httpBasicAuthConfig;
  }
  
  public function setOauthConfig(GoogleCloudAiplatformV1AuthConfigOauthConfig $oauthConfig)
  {
    $this->oauthConfig = $oauthConfig;
  }
  
  public function getOauthConfig()
  {
    return $this->oauthConfig;
  }
  
  public function setOidcConfig(GoogleCloudAiplatformV1AuthConfigOidcConfig $oidcConfig)
  {
    $this->oidcConfig = $oidcConfig;
  }
  
  public function getOidcConfig()
  {
    return $this->oidcConfig;
  }
}


class_alias(GoogleCloudAiplatformV1AuthConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AuthConfig');
