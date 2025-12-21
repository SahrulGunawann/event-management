<?php


namespace Google\Service\CloudObservability;

class Scope extends \Google\Model
{
  
  public $logScope;
  
  public $name;
  
  public $traceScope;
  
  public $updateTime;

  
  public function setLogScope($logScope)
  {
    $this->logScope = $logScope;
  }
  
  public function getLogScope()
  {
    return $this->logScope;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTraceScope($traceScope)
  {
    $this->traceScope = $traceScope;
  }
  
  public function getTraceScope()
  {
    return $this->traceScope;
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


class_alias(Scope::class, 'Google_Service_CloudObservability_Scope');
