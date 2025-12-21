<?php


namespace Google\Service\CloudLifeSciences;

class ContainerStartedEvent extends \Google\Model
{
  
  public $actionId;
  
  public $ipAddress;
  
  public $portMappings;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setPortMappings($portMappings)
  {
    $this->portMappings = $portMappings;
  }
  
  public function getPortMappings()
  {
    return $this->portMappings;
  }
}


class_alias(ContainerStartedEvent::class, 'Google_Service_CloudLifeSciences_ContainerStartedEvent');
