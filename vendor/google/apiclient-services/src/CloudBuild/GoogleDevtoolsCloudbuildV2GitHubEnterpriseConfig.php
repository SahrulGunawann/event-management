<?php


namespace Google\Service\CloudBuild;

class GoogleDevtoolsCloudbuildV2GitHubEnterpriseConfig extends \Google\Model
{
  
  public $apiKey;
  
  public $appId;
  
  public $appInstallationId;
  
  public $appSlug;
  
  public $hostUri;
  
  public $privateKeySecretVersion;
  
  public $serverVersion;
  protected $serviceDirectoryConfigType = GoogleDevtoolsCloudbuildV2ServiceDirectoryConfig::class;
  protected $serviceDirectoryConfigDataType = '';
  
  public $sslCa;
  
  public $webhookSecretSecretVersion;

  
  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }
  
  public function getApiKey()
  {
    return $this->apiKey;
  }
  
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


class_alias(GoogleDevtoolsCloudbuildV2GitHubEnterpriseConfig::class, 'Google_Service_CloudBuild_GoogleDevtoolsCloudbuildV2GitHubEnterpriseConfig');
