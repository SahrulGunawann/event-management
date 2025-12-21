<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1AuthConfig extends \Google\Collection
{
  
  public const AUTH_TYPE_AUTH_TYPE_UNSPECIFIED = 'AUTH_TYPE_UNSPECIFIED';
  
  public const AUTH_TYPE_USER_PASSWORD = 'USER_PASSWORD';
  
  public const AUTH_TYPE_OAUTH2_JWT_BEARER = 'OAUTH2_JWT_BEARER';
  
  public const AUTH_TYPE_OAUTH2_CLIENT_CREDENTIALS = 'OAUTH2_CLIENT_CREDENTIALS';
  
  public const AUTH_TYPE_SSH_PUBLIC_KEY = 'SSH_PUBLIC_KEY';
  
  public const AUTH_TYPE_OAUTH2_AUTH_CODE_FLOW = 'OAUTH2_AUTH_CODE_FLOW';
  
  public const AUTH_TYPE_GOOGLE_AUTHENTICATION = 'GOOGLE_AUTHENTICATION';
  
  public const AUTH_TYPE_OAUTH2_AUTH_CODE_FLOW_GOOGLE_MANAGED = 'OAUTH2_AUTH_CODE_FLOW_GOOGLE_MANAGED';
  protected $collection_key = 'additionalVariables';
  protected $additionalVariablesType = GoogleCloudConnectorsV1ConfigVariable::class;
  protected $additionalVariablesDataType = 'array';
  
  public $authKey;
  
  public $authType;
  protected $oauth2AuthCodeFlowType = GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlow::class;
  protected $oauth2AuthCodeFlowDataType = '';
  protected $oauth2AuthCodeFlowGoogleManagedType = GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlowGoogleManaged::class;
  protected $oauth2AuthCodeFlowGoogleManagedDataType = '';
  protected $oauth2ClientCredentialsType = GoogleCloudConnectorsV1AuthConfigOauth2ClientCredentials::class;
  protected $oauth2ClientCredentialsDataType = '';
  protected $oauth2JwtBearerType = GoogleCloudConnectorsV1AuthConfigOauth2JwtBearer::class;
  protected $oauth2JwtBearerDataType = '';
  protected $sshPublicKeyType = GoogleCloudConnectorsV1AuthConfigSshPublicKey::class;
  protected $sshPublicKeyDataType = '';
  protected $userPasswordType = GoogleCloudConnectorsV1AuthConfigUserPassword::class;
  protected $userPasswordDataType = '';

  
  public function setAdditionalVariables($additionalVariables)
  {
    $this->additionalVariables = $additionalVariables;
  }
  
  public function getAdditionalVariables()
  {
    return $this->additionalVariables;
  }
  
  public function setAuthKey($authKey)
  {
    $this->authKey = $authKey;
  }
  
  public function getAuthKey()
  {
    return $this->authKey;
  }
  
  public function setAuthType($authType)
  {
    $this->authType = $authType;
  }
  
  public function getAuthType()
  {
    return $this->authType;
  }
  
  public function setOauth2AuthCodeFlow(GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlow $oauth2AuthCodeFlow)
  {
    $this->oauth2AuthCodeFlow = $oauth2AuthCodeFlow;
  }
  
  public function getOauth2AuthCodeFlow()
  {
    return $this->oauth2AuthCodeFlow;
  }
  
  public function setOauth2AuthCodeFlowGoogleManaged(GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlowGoogleManaged $oauth2AuthCodeFlowGoogleManaged)
  {
    $this->oauth2AuthCodeFlowGoogleManaged = $oauth2AuthCodeFlowGoogleManaged;
  }
  
  public function getOauth2AuthCodeFlowGoogleManaged()
  {
    return $this->oauth2AuthCodeFlowGoogleManaged;
  }
  
  public function setOauth2ClientCredentials(GoogleCloudConnectorsV1AuthConfigOauth2ClientCredentials $oauth2ClientCredentials)
  {
    $this->oauth2ClientCredentials = $oauth2ClientCredentials;
  }
  
  public function getOauth2ClientCredentials()
  {
    return $this->oauth2ClientCredentials;
  }
  
  public function setOauth2JwtBearer(GoogleCloudConnectorsV1AuthConfigOauth2JwtBearer $oauth2JwtBearer)
  {
    $this->oauth2JwtBearer = $oauth2JwtBearer;
  }
  
  public function getOauth2JwtBearer()
  {
    return $this->oauth2JwtBearer;
  }
  
  public function setSshPublicKey(GoogleCloudConnectorsV1AuthConfigSshPublicKey $sshPublicKey)
  {
    $this->sshPublicKey = $sshPublicKey;
  }
  
  public function getSshPublicKey()
  {
    return $this->sshPublicKey;
  }
  
  public function setUserPassword(GoogleCloudConnectorsV1AuthConfigUserPassword $userPassword)
  {
    $this->userPassword = $userPassword;
  }
  
  public function getUserPassword()
  {
    return $this->userPassword;
  }
}


class_alias(GoogleCloudConnectorsV1AuthConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1AuthConfig');
