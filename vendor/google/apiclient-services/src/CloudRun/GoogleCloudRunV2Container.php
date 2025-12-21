<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Container extends \Google\Collection
{
  protected $collection_key = 'volumeMounts';
  
  public $args;
  
  public $baseImageUri;
  protected $buildInfoType = GoogleCloudRunV2BuildInfo::class;
  protected $buildInfoDataType = '';
  
  public $command;
  
  public $dependsOn;
  protected $envType = GoogleCloudRunV2EnvVar::class;
  protected $envDataType = 'array';
  
  public $image;
  protected $livenessProbeType = GoogleCloudRunV2Probe::class;
  protected $livenessProbeDataType = '';
  
  public $name;
  protected $portsType = GoogleCloudRunV2ContainerPort::class;
  protected $portsDataType = 'array';
  protected $resourcesType = GoogleCloudRunV2ResourceRequirements::class;
  protected $resourcesDataType = '';
  protected $sourceCodeType = GoogleCloudRunV2SourceCode::class;
  protected $sourceCodeDataType = '';
  protected $startupProbeType = GoogleCloudRunV2Probe::class;
  protected $startupProbeDataType = '';
  protected $volumeMountsType = GoogleCloudRunV2VolumeMount::class;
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
  
  public function setBaseImageUri($baseImageUri)
  {
    $this->baseImageUri = $baseImageUri;
  }
  
  public function getBaseImageUri()
  {
    return $this->baseImageUri;
  }
  
  public function setBuildInfo(GoogleCloudRunV2BuildInfo $buildInfo)
  {
    $this->buildInfo = $buildInfo;
  }
  
  public function getBuildInfo()
  {
    return $this->buildInfo;
  }
  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setDependsOn($dependsOn)
  {
    $this->dependsOn = $dependsOn;
  }
  
  public function getDependsOn()
  {
    return $this->dependsOn;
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
  
  public function setLivenessProbe(GoogleCloudRunV2Probe $livenessProbe)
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
  
  public function setResources(GoogleCloudRunV2ResourceRequirements $resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setSourceCode(GoogleCloudRunV2SourceCode $sourceCode)
  {
    $this->sourceCode = $sourceCode;
  }
  
  public function getSourceCode()
  {
    return $this->sourceCode;
  }
  
  public function setStartupProbe(GoogleCloudRunV2Probe $startupProbe)
  {
    $this->startupProbe = $startupProbe;
  }
  
  public function getStartupProbe()
  {
    return $this->startupProbe;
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


class_alias(GoogleCloudRunV2Container::class, 'Google_Service_CloudRun_GoogleCloudRunV2Container');
