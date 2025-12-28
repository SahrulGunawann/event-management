<?php


namespace Google\Service\DeveloperConnect;

class BitbucketDataCenterConfig extends \Google\Model
{
  protected $authorizerCredentialType = UserCredential::class;
  protected $authorizerCredentialDataType = '';
  
  public $hostUri;
  protected $readAuthorizerCredentialType = UserCredential::class;
  protected $readAuthorizerCredentialDataType = '';
  
  public $serverVersion;
  protected $serviceDirectoryConfigType = ServiceDirectoryConfig::class;
  protected $serviceDirectoryConfigDataType = '';
  
  public $sslCaCertificate;
  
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
  
  public function setServiceDirectoryConfig(ServiceDirectoryConfig $serviceDirectoryConfig)
  {
    $this->serviceDirectoryConfig = $serviceDirectoryConfig;
  }
  
  public function getServiceDirectoryConfig()
  {
    return $this->serviceDirectoryConfig;
  }
  
  public function setSslCaCertificate($sslCaCertificate)
  {
    $this->sslCaCertificate = $sslCaCertificate;
  }
  
  public function getSslCaCertificate()
  {
    return $this->sslCaCertificate;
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


class_alias(BitbucketDataCenterConfig::class, 'Google_Service_DeveloperConnect_BitbucketDataCenterConfig');
