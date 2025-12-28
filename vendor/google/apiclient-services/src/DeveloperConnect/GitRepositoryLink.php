<?php


namespace Google\Service\DeveloperConnect;

class GitRepositoryLink extends \Google\Model
{
  
  public $annotations;
  
  public $cloneUri;
  
  public $createTime;
  
  public $deleteTime;
  
  public $etag;
  
  public $gitProxyUri;
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  
  public $uid;
  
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
  
  public function setCloneUri($cloneUri)
  {
    $this->cloneUri = $cloneUri;
  }
  
  public function getCloneUri()
  {
    return $this->cloneUri;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGitProxyUri($gitProxyUri)
  {
    $this->gitProxyUri = $gitProxyUri;
  }
  
  public function getGitProxyUri()
  {
    return $this->gitProxyUri;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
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
  
  public function setWebhookId($webhookId)
  {
    $this->webhookId = $webhookId;
  }
  
  public function getWebhookId()
  {
    return $this->webhookId;
  }
}


class_alias(GitRepositoryLink::class, 'Google_Service_DeveloperConnect_GitRepositoryLink');
