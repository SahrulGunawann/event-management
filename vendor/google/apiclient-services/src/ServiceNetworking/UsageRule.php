<?php


namespace Google\Service\ServiceNetworking;

class UsageRule extends \Google\Model
{
  
  public $allowUnregisteredCalls;
  
  public $selector;
  
  public $skipServiceControl;

  
  public function setAllowUnregisteredCalls($allowUnregisteredCalls)
  {
    $this->allowUnregisteredCalls = $allowUnregisteredCalls;
  }
  
  public function getAllowUnregisteredCalls()
  {
    return $this->allowUnregisteredCalls;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
  
  public function setSkipServiceControl($skipServiceControl)
  {
    $this->skipServiceControl = $skipServiceControl;
  }
  
  public function getSkipServiceControl()
  {
    return $this->skipServiceControl;
  }
}


class_alias(UsageRule::class, 'Google_Service_ServiceNetworking_UsageRule');
