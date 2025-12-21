<?php


namespace Google\Service\CloudDeploy;

class ExecutionConfig extends \Google\Collection
{
  protected $collection_key = 'usages';
  
  public $artifactStorage;
  protected $defaultPoolType = DefaultPool::class;
  protected $defaultPoolDataType = '';
  
  public $executionTimeout;
  protected $privatePoolType = PrivatePool::class;
  protected $privatePoolDataType = '';
  
  public $serviceAccount;
  
  public $usages;
  
  public $verbose;
  
  public $workerPool;

  
  public function setArtifactStorage($artifactStorage)
  {
    $this->artifactStorage = $artifactStorage;
  }
  
  public function getArtifactStorage()
  {
    return $this->artifactStorage;
  }
  
  public function setDefaultPool(DefaultPool $defaultPool)
  {
    $this->defaultPool = $defaultPool;
  }
  
  public function getDefaultPool()
  {
    return $this->defaultPool;
  }
  
  public function setExecutionTimeout($executionTimeout)
  {
    $this->executionTimeout = $executionTimeout;
  }
  
  public function getExecutionTimeout()
  {
    return $this->executionTimeout;
  }
  
  public function setPrivatePool(PrivatePool $privatePool)
  {
    $this->privatePool = $privatePool;
  }
  
  public function getPrivatePool()
  {
    return $this->privatePool;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setUsages($usages)
  {
    $this->usages = $usages;
  }
  
  public function getUsages()
  {
    return $this->usages;
  }
  
  public function setVerbose($verbose)
  {
    $this->verbose = $verbose;
  }
  
  public function getVerbose()
  {
    return $this->verbose;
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


class_alias(ExecutionConfig::class, 'Google_Service_CloudDeploy_ExecutionConfig');
