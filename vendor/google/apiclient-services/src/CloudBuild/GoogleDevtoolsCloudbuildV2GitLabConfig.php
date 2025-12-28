<?php


namespace Google\Service\CloudBuild;

class GoogleDevtoolsCloudbuildV2GitLabConfig extends \Google\Model
{
  protected $authorizerCredentialType = UserCredential::class;
  protected $authorizerCredentialDataType = '';
  
  public $hostUri;
  protected $readAuthorizerCredentialType = UserCredential::class;
  protected $readAuthorizerCredentialDataType = '';
  
  public $serverVersion;
  protected $serviceDirectoryConfigType = GoogleDevtoolsCloudbuildV2ServiceDirectoryConfig::class;
  protected $serviceDirectoryConfigDataType = '';
  
  public $sslCa;
  
  public $webhookSecretSecretVersion;

  
  public function setAuthorizerCredential(UserCredential $authorizerCredential)
  {
    $this->authorizerCredential = $authorizerCredential;
  }
  
  public function getAuthorizerCredential()
  {
    return $this->authorizerCredential;
  }
  
  public function setHostUri($hostUri)
  {
    $this->hostUri = $hostUri;
  }
  
  public function getHostUri()
  {
    return $this->hostUri;
  }
  
  public function setReadAuthorizerCredential(UserCredential $readAuthorizerCredential)
  {
    $this->readAuthorizerCredential = $readAuthorizerCredential;
  }
  
  public function getReadAuthorizerCredential()
  {
    return $this->readAuthorizerCredential;
  }
  
  public function setServerVersion($serverVersion)
  {
    $this->serverVersion = $serverVersion;
  }
  
  public function getServerVersion()
  {
    return $this->serverVersion;
  }
  
  public function setServiceDirectoryConfig(GoogleDevtoolsCloudbuildV2ServiceDirectoryConfig $serviceDirectoryConfig)
  {
    $this->serviceDirectoryConfig = $serviceDirectoryConfig;
  }
  
  public function getServiceDirectoryConfig()
  {
    return $this->serviceDirectoryConfig;
  }
  
  public function setSslCa($sslCa)
  {
    $this->sslCa = $sslCa;
  }
  
  public function getSslCa()
  {
    return $this->sslCa;
  }
  
  public function setWebhookSecretSecretVersion($webhookSecretSecretVersion)
  {
    $this->webhookSecretSecretVersion = $webhookSecretSecretVersion;
  }
  
  public function getWebhookSecretSecretVersion()
  {
    return $this->webhookSecretSecretVersion;
  }
}


class_alias(GoogleDevtoolsCloudbuildV2GitLabConfig::class, 'Google_Service_CloudBuild_GoogleDevtoolsCloudbuildV2GitLabConfig');
