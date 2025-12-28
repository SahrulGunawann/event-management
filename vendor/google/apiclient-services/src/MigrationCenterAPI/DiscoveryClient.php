<?php


namespace Google\Service\MigrationCenterAPI;

class DiscoveryClient extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_OFFLINE = 'OFFLINE';
  
  public const STATE_DEGRADED = 'DEGRADED';
  
  public const STATE_EXPIRED = 'EXPIRED';
  protected $collection_key = 'errors';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
  public $expireTime;
  
  public $heartbeatTime;
  
  public $labels;
  
  public $name;
  
  public $serviceAccount;
  
  public $signalsEndpoint;
  
  public $source;
  
  public $state;
  
  public $ttl;
  
  public $updateTime;
  
  public $version;

  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setHeartbeatTime($heartbeatTime)
  {
    $this->heartbeatTime = $heartbeatTime;
  }
  
  public function getHeartbeatTime()
  {
    return $this->heartbeatTime;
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
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSignalsEndpoint($signalsEndpoint)
  {
    $this->signalsEndpoint = $signalsEndpoint;
  }
  
  public function getSignalsEndpoint()
  {
    return $this->signalsEndpoint;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(DiscoveryClient::class, 'Google_Service_MigrationCenterAPI_DiscoveryClient');
