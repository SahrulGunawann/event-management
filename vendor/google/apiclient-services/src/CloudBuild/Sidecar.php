<?php


namespace Google\Service\CloudBuild;

class Sidecar extends \Google\Collection
{
  protected $collection_key = 'volumeMounts';
  
  public $args;
  
  public $command;
  protected $envType = EnvVar::class;
  protected $envDataType = 'array';
  
  public $image;
  
  public $name;
  protected $readinessProbeType = Probe::class;
  protected $readinessProbeDataType = '';
  
  public $script;
  protected $securityContextType = SecurityContext::class;
  protected $securityContextDataType = '';
  protected $volumeMountsType = VolumeMount::class;
  protected $volumeMountsDataType = 'array';
  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReadinessProbe(Probe $readinessProbe)
  {
    $this->readinessProbe = $readinessProbe;
  }
  
  public function getReadinessProbe()
  {
    return $this->readinessProbe;
  }
  
  public function setScript($script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
  
  public function setSecurityContext(SecurityContext $securityContext)
  {
    $this->securityContext = $securityContext;
  }
  
  public function getSecurityContext()
  {
    return $this->securityContext;
  }
  
  public function setVolumeMounts($volumeMounts)
  {
    $this->volumeMounts = $volumeMounts;
  }
  
  public function getVolumeMounts()
  {
    return $this->volumeMounts;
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


class_alias(Sidecar::class, 'Google_Service_CloudBuild_Sidecar');
