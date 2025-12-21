<?php


namespace Google\Service\Batch;

class TaskSpec extends \Google\Collection
{
  protected $collection_key = 'volumes';
  protected $computeResourceType = ComputeResource::class;
  protected $computeResourceDataType = '';
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';
  
  public $environments;
  protected $lifecyclePoliciesType = LifecyclePolicy::class;
  protected $lifecyclePoliciesDataType = 'array';
  
  public $maxRetryCount;
  
  public $maxRunDuration;
  protected $runnablesType = Runnable::class;
  protected $runnablesDataType = 'array';
  protected $volumesType = Volume::class;
  protected $volumesDataType = 'array';

  
  public function setComputeResource(ComputeResource $computeResource)
  {
    $this->computeResource = $computeResource;
  }
  
  public function getComputeResource()
  {
    return $this->computeResource;
  }
  
  public function setEnvironment(Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
  }
  
  public function setLifecyclePolicies($lifecyclePolicies)
  {
    $this->lifecyclePolicies = $lifecyclePolicies;
  }
  
  public function getLifecyclePolicies()
  {
    return $this->lifecyclePolicies;
  }
  
  public function setMaxRetryCount($maxRetryCount)
  {
    $this->maxRetryCount = $maxRetryCount;
  }
  
  public function getMaxRetryCount()
  {
    return $this->maxRetryCount;
  }
  
  public function setMaxRunDuration($maxRunDuration)
  {
    $this->maxRunDuration = $maxRunDuration;
  }
  
  public function getMaxRunDuration()
  {
    return $this->maxRunDuration;
  }
  
  public function setRunnables($runnables)
  {
    $this->runnables = $runnables;
  }
  
  public function getRunnables()
  {
    return $this->runnables;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
}


class_alias(TaskSpec::class, 'Google_Service_Batch_TaskSpec');
