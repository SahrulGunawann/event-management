<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelContainerSpec extends \Google\Collection
{
  protected $collection_key = 'ports';
  
  public $args;
  
  public $command;
  
  public $deploymentTimeout;
  protected $envType = GoogleCloudAiplatformV1EnvVar::class;
  protected $envDataType = 'array';
  protected $grpcPortsType = GoogleCloudAiplatformV1Port::class;
  protected $grpcPortsDataType = 'array';
  protected $healthProbeType = GoogleCloudAiplatformV1Probe::class;
  protected $healthProbeDataType = '';
  
  public $healthRoute;
  
  public $imageUri;
  
  public $invokeRoutePrefix;
  protected $livenessProbeType = GoogleCloudAiplatformV1Probe::class;
  protected $livenessProbeDataType = '';
  protected $portsType = GoogleCloudAiplatformV1Port::class;
  protected $portsDataType = 'array';
  
  public $predictRoute;
  
  public $sharedMemorySizeMb;
  protected $startupProbeType = GoogleCloudAiplatformV1Probe::class;
  protected $startupProbeDataType = '';

  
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
  
  public function setDeploymentTimeout($deploymentTimeout)
  {
    $this->deploymentTimeout = $deploymentTimeout;
  }
  
  public function getDeploymentTimeout()
  {
    return $this->deploymentTimeout;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setGrpcPorts($grpcPorts)
  {
    $this->grpcPorts = $grpcPorts;
  }
  
  public function getGrpcPorts()
  {
    return $this->grpcPorts;
  }
  
  public function setHealthProbe(GoogleCloudAiplatformV1Probe $healthProbe)
  {
    $this->healthProbe = $healthProbe;
  }
  
  public function getHealthProbe()
  {
    return $this->healthProbe;
  }
  
  public function setHealthRoute($healthRoute)
  {
    $this->healthRoute = $healthRoute;
  }
  
  public function getHealthRoute()
  {
    return $this->healthRoute;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setInvokeRoutePrefix($invokeRoutePrefix)
  {
    $this->invokeRoutePrefix = $invokeRoutePrefix;
  }
  
  public function getInvokeRoutePrefix()
  {
    return $this->invokeRoutePrefix;
  }
  
  public function setLivenessProbe(GoogleCloudAiplatformV1Probe $livenessProbe)
  {
    $this->livenessProbe = $livenessProbe;
  }
  
  public function getLivenessProbe()
  {
    return $this->livenessProbe;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
  
  public function setPredictRoute($predictRoute)
  {
    $this->predictRoute = $predictRoute;
  }
  
  public function getPredictRoute()
  {
    return $this->predictRoute;
  }
  
  public function setSharedMemorySizeMb($sharedMemorySizeMb)
  {
    $this->sharedMemorySizeMb = $sharedMemorySizeMb;
  }
  
  public function getSharedMemorySizeMb()
  {
    return $this->sharedMemorySizeMb;
  }
  
  public function setStartupProbe(GoogleCloudAiplatformV1Probe $startupProbe)
  {
    $this->startupProbe = $startupProbe;
  }
  
  public function getStartupProbe()
  {
    return $this->startupProbe;
  }
}


class_alias(GoogleCloudAiplatformV1ModelContainerSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelContainerSpec');
