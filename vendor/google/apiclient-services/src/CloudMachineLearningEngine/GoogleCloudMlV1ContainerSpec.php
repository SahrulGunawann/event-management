<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ContainerSpec extends \Google\Collection
{
  protected $collection_key = 'ports';
  
  public $args;
  
  public $command;
  protected $envType = GoogleCloudMlV1EnvVar::class;
  protected $envDataType = 'array';
  
  public $image;
  protected $portsType = GoogleCloudMlV1ContainerPort::class;
  protected $portsDataType = 'array';

  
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
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
}


class_alias(GoogleCloudMlV1ContainerSpec::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ContainerSpec');
