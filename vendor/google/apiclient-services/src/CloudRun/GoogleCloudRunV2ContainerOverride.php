<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ContainerOverride extends \Google\Collection
{
  protected $collection_key = 'env';
  
  public $args;
  
  public $clearArgs;
  protected $envType = GoogleCloudRunV2EnvVar::class;
  protected $envDataType = 'array';
  
  public $name;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setClearArgs($clearArgs)
  {
    $this->clearArgs = $clearArgs;
  }
  
  public function getClearArgs()
  {
    return $this->clearArgs;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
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


class_alias(GoogleCloudRunV2ContainerOverride::class, 'Google_Service_CloudRun_GoogleCloudRunV2ContainerOverride');
