<?php


namespace Google\Service\GKEHub;

class MembershipFeature extends \Google\Model
{
  
  public $createTime;
  
  public $deleteTime;
  
  public $labels;
  protected $lifecycleStateType = LifecycleState::class;
  protected $lifecycleStateDataType = '';
  
  public $name;
  protected $specType = FeatureSpec::class;
  protected $specDataType = '';
  protected $stateType = FeatureState::class;
  protected $stateDataType = '';
  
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
  
  public function setLifecycleState(LifecycleState $lifecycleState)
  {
    $this->lifecycleState = $lifecycleState;
  }
  
  public function getLifecycleState()
  {
    return $this->lifecycleState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSpec(FeatureSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setState(FeatureState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(MembershipFeature::class, 'Google_Service_GKEHub_MembershipFeature');
