<?php


namespace Google\Service\GKEOnPrem;

class BareMetalNodePool extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_DEGRADED = 'DEGRADED';
  
  public $annotations;
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $etag;
  
  public $name;
  protected $nodePoolConfigType = BareMetalNodePoolConfig::class;
  protected $nodePoolConfigDataType = '';
  
  public $reconciling;
  
  public $state;
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';
  
  public $uid;
  
  public $updateTime;
  protected $upgradePolicyType = BareMetalNodePoolUpgradePolicy::class;
  protected $upgradePolicyDataType = '';

  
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
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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
  
  public function setNodePoolConfig(BareMetalNodePoolConfig $nodePoolConfig)
  {
    $this->nodePoolConfig = $nodePoolConfig;
  }
  
  public function getNodePoolConfig()
  {
    return $this->nodePoolConfig;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatus(ResourceStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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
  
  public function setUpgradePolicy(BareMetalNodePoolUpgradePolicy $upgradePolicy)
  {
    $this->upgradePolicy = $upgradePolicy;
  }
  
  public function getUpgradePolicy()
  {
    return $this->upgradePolicy;
  }
}


class_alias(BareMetalNodePool::class, 'Google_Service_GKEOnPrem_BareMetalNodePool');
