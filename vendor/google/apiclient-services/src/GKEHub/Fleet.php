<?php


namespace Google\Service\GKEHub;

class Fleet extends \Google\Model
{
  
  public $createTime;
  protected $defaultClusterConfigType = DefaultClusterConfig::class;
  protected $defaultClusterConfigDataType = '';
  
  public $deleteTime;
  
  public $displayName;
  
  public $labels;
  
  public $name;
  protected $stateType = FleetLifecycleState::class;
  protected $stateDataType = '';
  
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
  
  public function setDefaultClusterConfig(DefaultClusterConfig $defaultClusterConfig)
  {
    $this->defaultClusterConfig = $defaultClusterConfig;
  }
  
  public function getDefaultClusterConfig()
  {
    return $this->defaultClusterConfig;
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
  
  public function setState(FleetLifecycleState $state)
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


class_alias(Fleet::class, 'Google_Service_GKEHub_Fleet');
