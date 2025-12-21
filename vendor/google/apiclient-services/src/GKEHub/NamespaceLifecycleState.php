<?php


namespace Google\Service\GKEHub;

class NamespaceLifecycleState extends \Google\Model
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


class_alias(NamespaceLifecycleState::class, 'Google_Service_GKEHub_NamespaceLifecycleState');
