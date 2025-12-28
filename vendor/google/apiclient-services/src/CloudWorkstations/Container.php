<?php


namespace Google\Service\CloudWorkstations;

class Container extends \Google\Collection
{
  protected $collection_key = 'command';
  
  public $args;
  
  public $command;
  
  public $env;
  
  public $image;
  
  public $runAsUser;
  
  public $workingDir;

  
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
  
  public function setRunAsUser($runAsUser)
  {
    $this->runAsUser = $runAsUser;
  }
  
  public function getRunAsUser()
  {
    return $this->runAsUser;
  }
  
  public function setWorkingDir($workingDir)
  {
    $this->workingDir = $workingDir;
  }
  
  public function getWorkingDir()
  {
    return $this->workingDir;
  }
}


class_alias(Container::class, 'Google_Service_CloudWorkstations_Container');
