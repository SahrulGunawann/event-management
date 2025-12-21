<?php


namespace Google\Service\CloudBuild;

class GitHubEnterpriseConfig extends \Google\Model
{
  
  public $appId;
  
  public $createTime;
  
  public $displayName;
  
  public $hostUrl;
  
  public $name;
  
  public $peeredNetwork;
  protected $secretsType = GitHubEnterpriseSecrets::class;
  protected $secretsDataType = '';
  
  public $sslCa;
  
  public $webhookKey;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHostUrl($hostUrl)
  {
    $this->hostUrl = $hostUrl;
  }
  
  public function getHostUrl()
  {
    return $this->hostUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeeredNetwork($peeredNetwork)
  {
    $this->peeredNetwork = $peeredNetwork;
  }
  
  public function getPeeredNetwork()
  {
    return $this->peeredNetwork;
  }
  
  public function setSecrets(GitHubEnterpriseSecrets $secrets)
  {
    $this->secrets = $secrets;
  }
  
  public function getSecrets()
  {
    return $this->secrets;
  }
  
  public function setSslCa($sslCa)
  {
    $this->sslCa = $sslCa;
  }
  
  public function getSslCa()
  {
    return $this->sslCa;
  }
  
  public function setWebhookKey($webhookKey)
  {
    $this->webhookKey = $webhookKey;
  }
  
  public function getWebhookKey()
  {
    return $this->webhookKey;
  }
}


class_alias(GitHubEnterpriseConfig::class, 'Google_Service_CloudBuild_GitHubEnterpriseConfig');
