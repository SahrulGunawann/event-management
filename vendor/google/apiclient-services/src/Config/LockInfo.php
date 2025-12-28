<?php


namespace Google\Service\Config;

class LockInfo extends \Google\Model
{
  
  public $createTime;
  
  public $info;
  
  public $lockId;
  
  public $operation;
  
  public $version;
  
  public $who;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInfo($info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
  
  public function setLockId($lockId)
  {
    $this->lockId = $lockId;
  }
  
  public function getLockId()
  {
    return $this->lockId;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setWho($who)
  {
    $this->who = $who;
  }
  
  public function getWho()
  {
    return $this->who;
  }
}


class_alias(LockInfo::class, 'Google_Service_Config_LockInfo');
