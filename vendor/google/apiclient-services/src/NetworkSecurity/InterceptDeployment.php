<?php


namespace Google\Service\NetworkSecurity;

class InterceptDeployment extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_OUT_OF_SYNC = 'OUT_OF_SYNC';
  
  public const STATE_DELETE_FAILED = 'DELETE_FAILED';
  
  public $createTime;
  
  public $description;
  
  public $forwardingRule;
  
  public $interceptDeploymentGroup;
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  
  public $state;
  
  public $updateTime;

  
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
  
  public function setForwardingRule($forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
  
  public function setInterceptDeploymentGroup($interceptDeploymentGroup)
  {
    $this->interceptDeploymentGroup = $interceptDeploymentGroup;
  }
  
  public function getInterceptDeploymentGroup()
  {
    return $this->interceptDeploymentGroup;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(InterceptDeployment::class, 'Google_Service_NetworkSecurity_InterceptDeployment');
