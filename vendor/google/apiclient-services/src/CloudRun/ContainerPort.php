<?php


namespace Google\Service\CloudRun;

class ContainerPort extends \Google\Model
{
  
  public $containerPort;
  
  public $name;
  
  public $protocol;

  
  public function setContainerPort($containerPort)
  {
    $this->containerPort = $containerPort;
  }
  
  public function getContainerPort()
  {
    return $this->containerPort;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
}


class_alias(ContainerPort::class, 'Google_Service_CloudRun_ContainerPort');
