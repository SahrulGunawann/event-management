<?php


namespace Google\Service\Connectors;

class AuthConfig extends \Google\Collection
{
  protected $collection_key = 'additionalVariables';
  protected $additionalVariablesType = ConfigVariable::class;
  protected $additionalVariablesDataType = 'array';
  
  public $authType;
  protected $oauth2ClientCredentialsType = Oauth2ClientCredentials::class;
  protected $oauth2ClientCredentialsDataType = '';
  protected $oauth2JwtBearerType = Oauth2JwtBearer::class;
  protected $oauth2JwtBearerDataType = '';
  protected $sshPublicKeyType = SshPublicKey::class;
  protected $sshPublicKeyDataType = '';
  protected $userPasswordType = UserPassword::class;
  protected $userPasswordDataType = '';

  
  public function setAdditionalVariables($additionalVariables)
  {
    $this->additionalVariables = $additionalVariables;
  }
  
  public function getAdditionalVariables()
  {
    return $this->additionalVariables;
  }
  
  public function setAuthType($authType)
  {
    $this->authType = $authType;
  }
  
  public function getAuthType()
  {
    return $this->authType;
  }
  
  public function setOauth2ClientCredentials(Oauth2ClientCredentials $oauth2ClientCredentials)
  {
    $this->oauth2ClientCredentials = $oauth2ClientCredentials;
  }
  
  public function getOauth2ClientCredentials()
  {
    return $this->oauth2ClientCredentials;
  }
  
  public function setOauth2JwtBearer(Oauth2JwtBearer $oauth2JwtBearer)
  {
    $this->oauth2JwtBearer = $oauth2JwtBearer;
  }
  
  public function getOauth2JwtBearer()
  {
    return $this->oauth2JwtBearer;
  }
  
  public function setSshPublicKey(SshPublicKey $sshPublicKey)
  {
    $this->sshPublicKey = $sshPublicKey;
  }
  
  public function getSshPublicKey()
  {
    return $this->sshPublicKey;
  }
  
  public function setUserPassword(UserPassword $userPassword)
  {
    $this->userPassword = $userPassword;
  }
  
  public function getUserPassword()
  {
    return $this->userPassword;
  }
}


class_alias(AuthConfig::class, 'Google_Service_Connectors_AuthConfig');
