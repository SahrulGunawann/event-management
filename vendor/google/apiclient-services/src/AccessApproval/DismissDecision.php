<?php


namespace Google\Service\AccessApproval;

class DismissDecision extends \Google\Model
{
  
  public $dismissTime;
  
  public $implicit;

  
  public function setDismissTime($dismissTime)
  {
    $this->dismissTime = $dismissTime;
  }
  
  public function getDismissTime()
  {
    return $this->dismissTime;
  }
  
  public function setImplicit($implicit)
  {
    $this->implicit = $implicit;
  }
  
  public function getImplicit()
  {
    return $this->implicit;
  }
}


class_alias(DismissDecision::class, 'Google_Service_AccessApproval_DismissDecision');
