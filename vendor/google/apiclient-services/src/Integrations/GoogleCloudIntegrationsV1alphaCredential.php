<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCredential extends \Google\Model
{
  
  public const CREDENTIAL_TYPE_CREDENTIAL_TYPE_UNSPECIFIED = 'CREDENTIAL_TYPE_UNSPECIFIED';
  
  public const CREDENTIAL_TYPE_USERNAME_AND_PASSWORD = 'USERNAME_AND_PASSWORD';
  
  public const CREDENTIAL_TYPE_API_KEY = 'API_KEY';
  
  public const CREDENTIAL_TYPE_OAUTH2_AUTHORIZATION_CODE = 'OAUTH2_AUTHORIZATION_CODE';
  
  public const CREDENTIAL_TYPE_OAUTH2_IMPLICIT = 'OAUTH2_IMPLICIT';
  
  public const CREDENTIAL_TYPE_OAUTH2_CLIENT_CREDENTIALS = 'OAUTH2_CLIENT_CREDENTIALS';
  
  public const CREDENTIAL_TYPE_OAUTH2_RESOURCE_OWNER_CREDENTIALS = 'OAUTH2_RESOURCE_OWNER_CREDENTIALS';
  
  public const CREDENTIAL_TYPE_JWT = 'JWT';
  
  public const CREDENTIAL_TYPE_AUTH_TOKEN = 'AUTH_TOKEN';
  
  public const CREDENTIAL_TYPE_SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';
  
  public const CREDENTIAL_TYPE_CLIENT_CERTIFICATE_ONLY = 'CLIENT_CERTIFICATE_ONLY';
  
  public const CREDENTIAL_TYPE_OIDC_TOKEN = 'OIDC_TOKEN';
  protected $authTokenType = GoogleCloudIntegrationsV1alphaAuthToken::class;
  protected $authTokenDataType = '';
  
  public $credentialType;
  protected $jwtType = GoogleCloudIntegrationsV1alphaJwt::class;
  protected $jwtDataType = '';
  protected $oauth2AuthorizationCodeType = GoogleCloudIntegrationsV1alphaOAuth2AuthorizationCode::class;
  protected $oauth2AuthorizationCodeDataType = '';
  protected $oauth2ClientCredentialsType = GoogleCloudIntegrationsV1alphaOAuth2ClientCredentials::class;
  protected $oauth2ClientCredentialsDataType = '';
  protected $oauth2ResourceOwnerCredentialsType = GoogleCloudIntegrationsV1alphaOAuth2ResourceOwnerCredentials::class;
  protected $oauth2ResourceOwnerCredentialsDataType = '';
  protected $oidcTokenType = GoogleCloudIntegrationsV1alphaOidcToken::class;
  protected $oidcTokenDataType = '';
  protected $serviceAccountCredentialsType = GoogleCloudIntegrationsV1alphaServiceAccountCredentials::class;
  protected $serviceAccountCredentialsDataType = '';
  protected $usernameAndPasswordType = GoogleCloudIntegrationsV1alphaUsernameAndPassword::class;
  protected $usernameAndPasswordDataType = '';

  
  public function setAuthToken(GoogleCloudIntegrationsV1alphaAuthToken $authToken)
  {
    $this->authToken = $authToken;
  }
  
  public function getAuthToken()
  {
    return $this->authToken;
  }
  
  public function setCredentialType($credentialType)
  {
    $this->credentialType = $credentialType;
  }
  
  public function getCredentialType()
  {
    return $this->credentialType;
  }
  
  public function setJwt(GoogleCloudIntegrationsV1alphaJwt $jwt)
  {
    $this->jwt = $jwt;
  }
  
  public function getJwt()
  {
    return $this->jwt;
  }
  
  public function setOauth2AuthorizationCode(GoogleCloudIntegrationsV1alphaOAuth2AuthorizationCode $oauth2AuthorizationCode)
  {
    $this->oauth2AuthorizationCode = $oauth2AuthorizationCode;
  }
  
  public function getOauth2AuthorizationCode()
  {
    return $this->oauth2AuthorizationCode;
  }
  
  public function setOauth2ClientCredentials(GoogleCloudIntegrationsV1alphaOAuth2ClientCredentials $oauth2ClientCredentials)
  {
    $this->oauth2ClientCredentials = $oauth2ClientCredentials;
  }
  
  public function getOauth2ClientCredentials()
  {
    return $this->oauth2ClientCredentials;
  }
  
  public function setOauth2ResourceOwnerCredentials(GoogleCloudIntegrationsV1alphaOAuth2ResourceOwnerCredentials $oauth2ResourceOwnerCredentials)
  {
    $this->oauth2ResourceOwnerCredentials = $oauth2ResourceOwnerCredentials;
  }
  
  public function getOauth2ResourceOwnerCredentials()
  {
    return $this->oauth2ResourceOwnerCredentials;
  }
  
  public function setOidcToken(GoogleCloudIntegrationsV1alphaOidcToken $oidcToken)
  {
    $this->oidcToken = $oidcToken;
  }
  
  public function getOidcToken()
  {
    return $this->oidcToken;
  }
  
  public function setServiceAccountCredentials(GoogleCloudIntegrationsV1alphaServiceAccountCredentials $serviceAccountCredentials)
  {
    $this->serviceAccountCredentials = $serviceAccountCredentials;
  }
  
  public function getServiceAccountCredentials()
  {
    return $this->serviceAccountCredentials;
  }
  
  public function setUsernameAndPassword(GoogleCloudIntegrationsV1alphaUsernameAndPassword $usernameAndPassword)
  {
    $this->usernameAndPassword = $usernameAndPassword;
  }
  
  public function getUsernameAndPassword()
  {
    return $this->usernameAndPassword;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCredential::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCredential');
