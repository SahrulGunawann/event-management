<?php


namespace Google\Service\VMwareEngine;

class ExternalAddress extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public $createTime;
  
  public $description;
  
  public $externalIp;
  
  public $internalIp;
  
  public $name;
  
  public $state;
  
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExternalIp($externalIp)
  {
    $this->externalIp = $externalIp;
  }
  
  public function getExternalIp()
  {
    return $this->externalIp;
  }
  
  public function setInternalIp($internalIp)
  {
    $this->internalIp = $internalIp;
  }
  
  public function getInternalIp()
  {
    return $this->internalIp;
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


class_alias(ExternalAddress::class, 'Google_Service_VMwareEngine_ExternalAddress');
