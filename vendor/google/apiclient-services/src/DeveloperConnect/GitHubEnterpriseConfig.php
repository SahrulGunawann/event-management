<?php


namespace Google\Service\DeveloperConnect;

class GitHubEnterpriseConfig extends \Google\Model
{
  
  public $appId;
  
  public $appInstallationId;
  
  public $appSlug;
  
  public $hostUri;
  
  public $installationUri;
  
  public $privateKeySecretVersion;
  
  public $serverVersion;
  protected $serviceDirectoryConfig;
  protected $serviceDirectoryConfigType = ServiceDirectoryConfig::class;
  protected $serviceDirectoryConfigDataType = '';
  
  public $sslCaCertificate;
  
  public $webhookSecretSecretVersion;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAppInstallationId($appInstallationId)
  {
    $this->appInstallationId = $appInstallationId;
  }
  
  public function getAppInstallationId()
  {
    return $this->appInstallationId;
  }
  
  public function setAppSlug($appSlug)
  {
    $this->appSlug = $appSlug;
  }
  
  public function getAppSlug()
  {
    return $this->appSlug;
  }
  
  public function setHostUri($hostUri)
  {
    $this->hostUri = $hostUri;
  }
  
  public function getHostUri()
  {
    return $this->hostUri;
  }
  
  public function setInstallationUri($installationUri)
  {
    $this->installationUri = $installationUri;
  }
  
  public function getInstallationUri()
  {
    return $this->installationUri;
  }
  
  public function setPrivateKeySecretVersion($privateKeySecretVersion)
  {
    $this->privateKeySecretVersion = $privateKeySecretVersion;
  }
  
  public function getPrivateKeySecretVersion()
  {
    return $this->privateKeySecretVersion;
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


class_alias(GitHubEnterpriseConfig::class, 'Google_Service_DeveloperConnect_GitHubEnterpriseConfig');
