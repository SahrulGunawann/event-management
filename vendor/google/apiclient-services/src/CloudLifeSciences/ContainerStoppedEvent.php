<?php


namespace Google\Service\CloudLifeSciences;

class ContainerStoppedEvent extends \Google\Model
{
  
  public $actionId;
  
  public $exitStatus;
  
  public $stderr;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setExitStatus($exitStatus)
  {
    $this->exitStatus = $exitStatus;
  }
  
  public function getExitStatus()
  {
    return $this->exitStatus;
  }
  
  public function setStderr($stderr)
  {
    $this->stderr = $stderr;
  }
  
  public function getStderr()
  {
    return $this->stderr;
  }
}


class_alias(ContainerStoppedEvent::class, 'Google_Service_CloudLifeSciences_ContainerStoppedEvent');
