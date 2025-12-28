<?php


namespace Google\Service\CloudRun;

class Container extends \Google\Collection
{
  protected $collection_key = 'volumeMounts';
  
  public $args;
  
  public $command;
  protected $envType = EnvVar::class;
  protected $envDataType = 'array';
  protected $envFromType = EnvFromSource::class;
  protected $envFromDataType = 'array';
  
  public $image;
  
  public $imagePullPolicy;
  protected $livenessProbeType = Probe::class;
  protected $livenessProbeDataType = '';
  
  public $name;
  protected $portsType = ContainerPort::class;
  protected $portsDataType = 'array';
  protected $readinessProbeType = Probe::class;
  protected $readinessProbeDataType = '';
  protected $resourcesType = ResourceRequirements::class;
  protected $resourcesDataType = '';
  protected $securityContextType = SecurityContext::class;
  protected $securityContextDataType = '';
  protected $startupProbeType = Probe::class;
  protected $startupProbeDataType = '';
  
  public $terminationMessagePath;
  
  public $terminationMessagePolicy;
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
  
  public function setEnvFrom($envFrom)
  {
    $this->envFrom = $envFrom;
  }
  
  public function getEnvFrom()
  {
    return $this->envFrom;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setImagePullPolicy($imagePullPolicy)
  {
    $this->imagePullPolicy = $imagePullPolicy;
  }
  
  public function getImagePullPolicy()
  {
    return $this->imagePullPolicy;
  }
  
  public function setLivenessProbe(Probe $livenessProbe)
  {
    $this->livenessProbe = $livenessProbe;
  }
  
  public function getLivenessProbe()
  {
    return $this->livenessProbe;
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
  
  public function setReadinessProbe(Probe $readinessProbe)
  {
    $this->readinessProbe = $readinessProbe;
  }
  
  public function getReadinessProbe()
  {
    return $this->readinessProbe;
  }
  
  public function setResources(ResourceRequirements $resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setSecurityContext(SecurityContext $securityContext)
  {
    $this->securityContext = $securityContext;
  }
  
  public function getSecurityContext()
  {
    return $this->securityContext;
  }
  
  public function setStartupProbe(Probe $startupProbe)
  {
    $this->startupProbe = $startupProbe;
  }
  
  public function getStartupProbe()
  {
    return $this->startupProbe;
  }
  
  public function setTerminationMessagePath($terminationMessagePath)
  {
    $this->terminationMessagePath = $terminationMessagePath;
  }
  
  public function getTerminationMessagePath()
  {
    return $this->terminationMessagePath;
  }
  
  public function setTerminationMessagePolicy($terminationMessagePolicy)
  {
    $this->terminationMessagePolicy = $terminationMessagePolicy;
  }
  
  public function getTerminationMessagePolicy()
  {
    return $this->terminationMessagePolicy;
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


class_alias(Container::class, 'Google_Service_CloudRun_Container');
