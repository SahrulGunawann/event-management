<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ContainerPort extends \Google\Model
{
  
  public $containerPort;
  
  public $name;

  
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
}


class_alias(GoogleCloudRunV2ContainerPort::class, 'Google_Service_CloudRun_GoogleCloudRunV2ContainerPort');
