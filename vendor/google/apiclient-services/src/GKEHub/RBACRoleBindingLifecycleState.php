<?php


namespace Google\Service\GKEHub;

class RBACRoleBindingLifecycleState extends \Google\Model
{
  
  public $code;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(RBACRoleBindingLifecycleState::class, 'Google_Service_GKEHub_RBACRoleBindingLifecycleState');
