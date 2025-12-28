<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineSpecDeploymentSpec extends \Google\Collection
{
  protected $collection_key = 'secretEnv';
  
  public $containerConcurrency;
  protected $envType = GoogleCloudAiplatformV1EnvVar::class;
  protected $envDataType = 'array';
  
  public $maxInstances;
  
  public $minInstances;
  protected $pscInterfaceConfigType = GoogleCloudAiplatformV1PscInterfaceConfig::class;
  protected $pscInterfaceConfigDataType = '';
  
  public $resourceLimits;
  protected $secretEnvType = GoogleCloudAiplatformV1SecretEnvVar::class;
  protected $secretEnvDataType = 'array';

  
  public function setContainerConcurrency($containerConcurrency)
  {
    $this->containerConcurrency = $containerConcurrency;
  }
  
  public function getContainerConcurrency()
  {
    return $this->containerConcurrency;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setMaxInstances($maxInstances)
  {
    $this->maxInstances = $maxInstances;
  }
  
  public function getMaxInstances()
  {
    return $this->maxInstances;
  }
  
  public function setMinInstances($minInstances)
  {
    $this->minInstances = $minInstances;
  }
  
  public function getMinInstances()
  {
    return $this->minInstances;
  }
  
  public function setPscInterfaceConfig(GoogleCloudAiplatformV1PscInterfaceConfig $pscInterfaceConfig)
  {
    $this->pscInterfaceConfig = $pscInterfaceConfig;
  }
  
  public function getPscInterfaceConfig()
  {
    return $this->pscInterfaceConfig;
  }
  
  public function setResourceLimits($resourceLimits)
  {
    $this->resourceLimits = $resourceLimits;
  }
  
  public function getResourceLimits()
  {
    return $this->resourceLimits;
  }
  
  public function setSecretEnv($secretEnv)
  {
    $this->secretEnv = $secretEnv;
  }
  
  public function getSecretEnv()
  {
    return $this->secretEnv;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineSpecDeploymentSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineSpecDeploymentSpec');
