<?php


namespace Google\Service\SecureSourceManager;

class Hook extends \Google\Collection
{
  protected $collection_key = 'events';
  
  public $createTime;
  
  public $disabled;
  
  public $events;
  
  public $name;
  protected $pushOptionType = PushOption::class;
  protected $pushOptionDataType = '';
  
  public $sensitiveQueryString;
  
  public $targetUri;
  
  public $uid;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPushOption(PushOption $pushOption)
  {
    $this->pushOption = $pushOption;
  }
  
  public function getPushOption()
  {
    return $this->pushOption;
  }
  
  public function setSensitiveQueryString($sensitiveQueryString)
  {
    $this->sensitiveQueryString = $sensitiveQueryString;
  }
  
  public function getSensitiveQueryString()
  {
    return $this->sensitiveQueryString;
  }
  
  public function setTargetUri($targetUri)
  {
    $this->targetUri = $targetUri;
  }
  
  public function getTargetUri()
  {
    return $this->targetUri;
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
}


class_alias(Hook::class, 'Google_Service_SecureSourceManager_Hook');
