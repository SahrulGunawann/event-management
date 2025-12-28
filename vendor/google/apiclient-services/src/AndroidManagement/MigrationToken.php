<?php


namespace Google\Service\AndroidManagement;

class MigrationToken extends \Google\Model
{
  
  public const MANAGEMENT_MODE_MANAGEMENT_MODE_UNSPECIFIED = 'MANAGEMENT_MODE_UNSPECIFIED';
  
  public const MANAGEMENT_MODE_WORK_PROFILE_PERSONALLY_OWNED = 'WORK_PROFILE_PERSONALLY_OWNED';
  
  public const MANAGEMENT_MODE_WORK_PROFILE_COMPANY_OWNED = 'WORK_PROFILE_COMPANY_OWNED';
  
  public const MANAGEMENT_MODE_FULLY_MANAGED = 'FULLY_MANAGED';
  
  public $additionalData;
  
  public $createTime;
  
  public $device;
  
  public $deviceId;
  
  public $expireTime;
  
  public $managementMode;
  
  public $name;
  
  public $policy;
  
  public $ttl;
  
  public $userId;
  
  public $value;

  
  public function setAdditionalData($additionalData)
  {
    $this->additionalData = $additionalData;
  }
  
  public function getAdditionalData()
  {
    return $this->additionalData;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDevice($device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setManagementMode($managementMode)
  {
    $this->managementMode = $managementMode;
  }
  
  public function getManagementMode()
  {
    return $this->managementMode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(MigrationToken::class, 'Google_Service_AndroidManagement_MigrationToken');
