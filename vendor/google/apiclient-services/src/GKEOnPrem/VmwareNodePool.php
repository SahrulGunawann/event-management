<?php


namespace Google\Service\GKEOnPrem;

class VmwareNodePool extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_DEGRADED = 'DEGRADED';
  
  public $annotations;
  protected $configType = VmwareNodeConfig::class;
  protected $configDataType = '';
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $etag;
  
  public $name;
  protected $nodePoolAutoscalingType = VmwareNodePoolAutoscalingConfig::class;
  protected $nodePoolAutoscalingDataType = '';
  
  public $onPremVersion;
  
  public $reconciling;
  
  public $state;
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setConfig(VmwareNodeConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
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
  
  public function setNodePoolAutoscaling(VmwareNodePoolAutoscalingConfig $nodePoolAutoscaling)
  {
    $this->nodePoolAutoscaling = $nodePoolAutoscaling;
  }
  
  public function getNodePoolAutoscaling()
  {
    return $this->nodePoolAutoscaling;
  }
  
  public function setOnPremVersion($onPremVersion)
  {
    $this->onPremVersion = $onPremVersion;
  }
  
  public function getOnPremVersion()
  {
    return $this->onPremVersion;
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
}


class_alias(VmwareNodePool::class, 'Google_Service_GKEOnPrem_VmwareNodePool');
