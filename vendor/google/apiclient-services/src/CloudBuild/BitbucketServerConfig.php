<?php


namespace Google\Service\CloudBuild;

class BitbucketServerConfig extends \Google\Collection
{
  protected $collection_key = 'connectedRepositories';
  
  public $apiKey;
  protected $connectedRepositoriesType = BitbucketServerRepositoryId::class;
  protected $connectedRepositoriesDataType = 'array';
  
  public $createTime;
  
  public $hostUri;
  
  public $name;
  
  public $peeredNetwork;
  protected $secretsType = BitbucketServerSecrets::class;
  protected $secretsDataType = '';
  
  public $sslCa;
  
  public $username;
  
  public $webhookKey;

  
  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }
  
  public function getApiKey()
  {
    return $this->apiKey;
  }
  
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
  
  public function setHostUri($hostUri)
  {
    $this->hostUri = $hostUri;
  }
  
  public function getHostUri()
  {
    return $this->hostUri;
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
  
  public function setSecrets(BitbucketServerSecrets $secrets)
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


class_alias(BitbucketServerConfig::class, 'Google_Service_CloudBuild_BitbucketServerConfig');
