<?php


namespace Google\Service\GKEHub;

class RBACRoleBindingActuationRBACRoleBindingState extends \Google\Model
{
  
  public const STATE_ROLE_BINDING_STATE_UNSPECIFIED = 'ROLE_BINDING_STATE_UNSPECIFIED';
  
  public const STATE_OK = 'OK';
  
  public const STATE_CUSTOM_ROLE_MISSING_FROM_CLUSTER = 'CUSTOM_ROLE_MISSING_FROM_CLUSTER';
  
  public $description;
  
  public $state;
  
  public $updateTime;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(RBACRoleBindingActuationRBACRoleBindingState::class, 'Google_Service_GKEHub_RBACRoleBindingActuationRBACRoleBindingState');
