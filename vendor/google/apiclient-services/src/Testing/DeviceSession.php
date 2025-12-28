<?php


namespace Google\Service\Testing;

class DeviceSession extends \Google\Collection
{
  
  public const STATE_SESSION_STATE_UNSPECIFIED = 'SESSION_STATE_UNSPECIFIED';
  
  public const STATE_REQUESTED = 'REQUESTED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const STATE_FINISHED = 'FINISHED';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATE_ERROR = 'ERROR';
  protected $collection_key = 'stateHistories';
  
  public $activeStartTime;
  protected $androidDeviceType = AndroidDevice::class;
  protected $androidDeviceDataType = '';
  
  public $createTime;
  
  public $displayName;
  
  public $expireTime;
  
  public $inactivityTimeout;
  
  public $name;
  
  public $state;
  protected $stateHistoriesType = SessionStateEvent::class;
  protected $stateHistoriesDataType = 'array';
  
  public $ttl;

  
  public function setActiveStartTime($activeStartTime)
  {
    $this->activeStartTime = $activeStartTime;
  }
  
  public function getActiveStartTime()
  {
    return $this->activeStartTime;
  }
  
  public function setAndroidDevice(AndroidDevice $androidDevice)
  {
    $this->androidDevice = $androidDevice;
  }
  
  public function getAndroidDevice()
  {
    return $this->androidDevice;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setInactivityTimeout($inactivityTimeout)
  {
    $this->inactivityTimeout = $inactivityTimeout;
  }
  
  public function getInactivityTimeout()
  {
    return $this->inactivityTimeout;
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
  
  public function setStateHistories($stateHistories)
  {
    $this->stateHistories = $stateHistories;
  }
  
  public function getStateHistories()
  {
    return $this->stateHistories;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(DeviceSession::class, 'Google_Service_Testing_DeviceSession');
