<?php


namespace Google\Service\CloudBuild;

class Repository extends \Google\Model
{
  
  public $annotations;
  
  public $createTime;
  
  public $etag;
  
  public $name;
  
  public $remoteUri;
  
  public $updateTime;
  
  public $webhookId;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRemoteUri($remoteUri)
  {
    $this->remoteUri = $remoteUri;
  }
  
  public function getRemoteUri()
  {
    return $this->remoteUri;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWebhookId($webhookId)
  {
    $this->webhookId = $webhookId;
  }
  
  public function getWebhookId()
  {
    return $this->webhookId;
  }
}


class_alias(Repository::class, 'Google_Service_CloudBuild_Repository');
