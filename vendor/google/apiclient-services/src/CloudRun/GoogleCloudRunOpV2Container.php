<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2Container extends \Google\Collection
{
  protected $collection_key = 'volumeMounts';
  
  public $args;
  
  public $command;
  protected $envType = GoogleCloudRunOpV2EnvVar::class;
  protected $envDataType = 'array';
  
  public $image;
  
  public $name;
  protected $portsType = GoogleCloudRunOpV2ContainerPort::class;
  protected $portsDataType = 'array';
  protected $resourcesType = GoogleCloudRunOpV2ResourceRequirements::class;
  protected $resourcesDataType = '';
  protected $volumeMountsType = GoogleCloudRunOpV2VolumeMount::class;
  protected $volumeMountsDataType = 'array';

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
  
  public function setResources(GoogleCloudRunOpV2ResourceRequirements $resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setVolumeMounts($volumeMounts)
  {
    $this->volumeMounts = $volumeMounts;
  }
  
  public function getVolumeMounts()
  {
    return $this->volumeMounts;
  }
}


class_alias(GoogleCloudRunOpV2Container::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2Container');
