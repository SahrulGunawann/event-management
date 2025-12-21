<?php


namespace Google\Service\SecureSourceManager;

class Repository extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $etag;
  protected $initialConfigType = InitialConfig::class;
  protected $initialConfigDataType = '';
  
  public $instance;
  
  public $name;
  
  public $uid;
  
  public $updateTime;
  protected $urisType = URIs::class;
  protected $urisDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInitialConfig(InitialConfig $initialConfig)
  {
    $this->initialConfig = $initialConfig;
  }
  
  public function getInitialConfig()
  {
    return $this->initialConfig;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUris(URIs $uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
}


class_alias(Repository::class, 'Google_Service_SecureSourceManager_Repository');
