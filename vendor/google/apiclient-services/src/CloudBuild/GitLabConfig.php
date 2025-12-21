<?php


namespace Google\Service\CloudBuild;

class GitLabConfig extends \Google\Collection
{
  protected $collection_key = 'connectedRepositories';
  protected $connectedRepositoriesType = GitLabRepositoryId::class;
  protected $connectedRepositoriesDataType = 'array';
  
  public $createTime;
  protected $enterpriseConfigType = GitLabEnterpriseConfig::class;
  protected $enterpriseConfigDataType = '';
  
  public $name;
  protected $secretsType = GitLabSecrets::class;
  protected $secretsDataType = '';
  
  public $username;
  
  public $webhookKey;

  
  public function setConnectedRepositories($connectedRepositories)
  {
    $this->connectedRepositories = $connectedRepositories;
  }
  
  public function getConnectedRepositories()
  {
    return $this->connectedRepositories;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEnterpriseConfig(GitLabEnterpriseConfig $enterpriseConfig)
  {
    $this->enterpriseConfig = $enterpriseConfig;
  }
  
  public function getEnterpriseConfig()
  {
    return $this->enterpriseConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecrets(GitLabSecrets $secrets)
  {
    $this->secrets = $secrets;
  }
  
  public function getSecrets()
  {
    return $this->secrets;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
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


class_alias(GitLabConfig::class, 'Google_Service_CloudBuild_GitLabConfig');
