<?php


namespace Google\Service\VMwareEngine;

class HcxActivationKey extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_CONSUMED = 'CONSUMED';
  
  public const STATE_CREATING = 'CREATING';
  
  public $activationKey;
  
  public $createTime;
  
  public $name;
  
  public $state;
  
  public $uid;

  
  public function setActivationKey($activationKey)
  {
    $this->activationKey = $activationKey;
  }
  
  public function getActivationKey()
  {
    return $this->activationKey;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
}


class_alias(HcxActivationKey::class, 'Google_Service_VMwareEngine_HcxActivationKey');
