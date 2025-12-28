<?php


namespace Google\Service\ContainerAnalysis;

class Command extends \Google\Collection
{
  protected $collection_key = 'waitFor';
  
  public $args;
  
  public $dir;
  
  public $env;
  
  public $id;
  
  public $name;
  
  public $waitFor;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setDir($dir)
  {
    $this->dir = $dir;
  }
  
  public function getDir()
  {
    return $this->dir;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWaitFor($waitFor)
  {
    $this->waitFor = $waitFor;
  }
  
  public function getWaitFor()
  {
    return $this->waitFor;
  }
}


class_alias(Command::class, 'Google_Service_ContainerAnalysis_Command');
