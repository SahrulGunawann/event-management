<?php


namespace Google\Service\GKEHub;

class Scope extends \Google\Model
{
  
  public $createTime;
  
  public $deleteTime;
  
  public $labels;
  
  public $name;
  
  public $namespaceLabels;
  protected $stateType = ScopeLifecycleState::class;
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
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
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
  
  public function setNamespaceLabels($namespaceLabels)
  {
    $this->namespaceLabels = $namespaceLabels;
  }
  
  public function getNamespaceLabels()
  {
    return $this->namespaceLabels;
  }
  
  public function setState(ScopeLifecycleState $state)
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


class_alias(Scope::class, 'Google_Service_GKEHub_Scope');
