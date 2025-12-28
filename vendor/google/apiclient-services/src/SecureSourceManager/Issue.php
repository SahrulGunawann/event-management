<?php


namespace Google\Service\SecureSourceManager;

class Issue extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_OPEN = 'OPEN';
  
  public const STATE_CLOSED = 'CLOSED';
  
  public $body;
  
  public $closeTime;
  
  public $createTime;
  
  public $etag;
  
  public $name;
  
  public $state;
  
  public $title;
  
  public $updateTime;

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setCloseTime($closeTime)
  {
    $this->closeTime = $closeTime;
  }
  
  public function getCloseTime()
  {
    return $this->closeTime;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Issue::class, 'Google_Service_SecureSourceManager_Issue');
