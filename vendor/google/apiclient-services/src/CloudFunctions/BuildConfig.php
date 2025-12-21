<?php


namespace Google\Service\CloudFunctions;

class BuildConfig extends \Google\Model
{
  
  public const DOCKER_REGISTRY_DOCKER_REGISTRY_UNSPECIFIED = 'DOCKER_REGISTRY_UNSPECIFIED';
  
  public const DOCKER_REGISTRY_CONTAINER_REGISTRY = 'CONTAINER_REGISTRY';
  
  public const DOCKER_REGISTRY_ARTIFACT_REGISTRY = 'ARTIFACT_REGISTRY';
  protected $automaticUpdatePolicyType = AutomaticUpdatePolicy::class;
  protected $automaticUpdatePolicyDataType = '';
  
  public $build;
  
  public $dockerRegistry;
  
  public $dockerRepository;
  
  public $entryPoint;
  
  public $environmentVariables;
  protected $onDeployUpdatePolicyType = OnDeployUpdatePolicy::class;
  protected $onDeployUpdatePolicyDataType = '';
  
  public $runtime;
  
  public $serviceAccount;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';
  protected $sourceProvenanceType = SourceProvenance::class;
  protected $sourceProvenanceDataType = '';
  
  public $sourceToken;
  
  public $workerPool;

  
  public function setAutomaticUpdatePolicy(AutomaticUpdatePolicy $automaticUpdatePolicy)
  {
    $this->automaticUpdatePolicy = $automaticUpdatePolicy;
  }
  
  public function getAutomaticUpdatePolicy()
  {
    return $this->automaticUpdatePolicy;
  }
  
  public function setBuild($build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setDockerRegistry($dockerRegistry)
  {
    $this->dockerRegistry = $dockerRegistry;
  }
  
  public function getDockerRegistry()
  {
    return $this->dockerRegistry;
  }
  
  public function setDockerRepository($dockerRepository)
  {
    $this->dockerRepository = $dockerRepository;
  }
  
  public function getDockerRepository()
  {
    return $this->dockerRepository;
  }
  
  public function setEntryPoint($entryPoint)
  {
    $this->entryPoint = $entryPoint;
  }
  
  public function getEntryPoint()
  {
    return $this->entryPoint;
  }
  
  public function setEnvironmentVariables($environmentVariables)
  {
    $this->environmentVariables = $environmentVariables;
  }
  
  public function getEnvironmentVariables()
  {
    return $this->environmentVariables;
  }
  
  public function setOnDeployUpdatePolicy(OnDeployUpdatePolicy $onDeployUpdatePolicy)
  {
    $this->onDeployUpdatePolicy = $onDeployUpdatePolicy;
  }
  
  public function getOnDeployUpdatePolicy()
  {
    return $this->onDeployUpdatePolicy;
  }
  
  public function setRuntime($runtime)
  {
    $this->runtime = $runtime;
  }
  
  public function getRuntime()
  {
    return $this->runtime;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSourceProvenance(SourceProvenance $sourceProvenance)
  {
    $this->sourceProvenance = $sourceProvenance;
  }
  
  public function getSourceProvenance()
  {
    return $this->sourceProvenance;
  }
  
  public function setSourceToken($sourceToken)
  {
    $this->sourceToken = $sourceToken;
  }
  
  public function getSourceToken()
  {
    return $this->sourceToken;
  }
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(BuildConfig::class, 'Google_Service_CloudFunctions_BuildConfig');
