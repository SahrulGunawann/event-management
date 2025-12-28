<?php


namespace Google\Service\GKEHub;

class MembershipBindingLifecycleState extends \Google\Model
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


class_alias(MembershipBindingLifecycleState::class, 'Google_Service_GKEHub_MembershipBindingLifecycleState');
