<?php


namespace Google\Service\Batch;

class TaskGroup extends \Google\Collection
{
  
  public const SCHEDULING_POLICY_SCHEDULING_POLICY_UNSPECIFIED = 'SCHEDULING_POLICY_UNSPECIFIED';
  
  public const SCHEDULING_POLICY_AS_SOON_AS_POSSIBLE = 'AS_SOON_AS_POSSIBLE';
  
  public const SCHEDULING_POLICY_IN_ORDER = 'IN_ORDER';
  protected $collection_key = 'taskEnvironments';
  
  public $name;
  
  public $parallelism;
  
  public $permissiveSsh;
  
  public $requireHostsFile;
  
  public $runAsNonRoot;
  
  public $schedulingPolicy;
  
  public $taskCount;
  
  public $taskCountPerNode;
  protected $taskEnvironmentsType = Environment::class;
  protected $taskEnvironmentsDataType = 'array';
  protected $taskSpecType = TaskSpec::class;
  protected $taskSpecDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParallelism($parallelism)
  {
    $this->parallelism = $parallelism;
  }
  
  public function getParallelism()
  {
    return $this->parallelism;
  }
  
  public function setPermissiveSsh($permissiveSsh)
  {
    $this->permissiveSsh = $permissiveSsh;
  }
  
  public function getPermissiveSsh()
  {
    return $this->permissiveSsh;
  }
  
  public function setRequireHostsFile($requireHostsFile)
  {
    $this->requireHostsFile = $requireHostsFile;
  }
  
  public function getRequireHostsFile()
  {
    return $this->requireHostsFile;
  }
  
  public function setRunAsNonRoot($runAsNonRoot)
  {
    $this->runAsNonRoot = $runAsNonRoot;
  }
  
  public function getRunAsNonRoot()
  {
    return $this->runAsNonRoot;
  }
  
  public function setSchedulingPolicy($schedulingPolicy)
  {
    $this->schedulingPolicy = $schedulingPolicy;
  }
  
  public function getSchedulingPolicy()
  {
    return $this->schedulingPolicy;
  }
  
  public function setTaskCount($taskCount)
  {
    $this->taskCount = $taskCount;
  }
  
  public function getTaskCount()
  {
    return $this->taskCount;
  }
  
  public function setTaskCountPerNode($taskCountPerNode)
  {
    $this->taskCountPerNode = $taskCountPerNode;
  }
  
  public function getTaskCountPerNode()
  {
    return $this->taskCountPerNode;
  }
  
  public function setTaskEnvironments($taskEnvironments)
  {
    $this->taskEnvironments = $taskEnvironments;
  }
  
  public function getTaskEnvironments()
  {
    return $this->taskEnvironments;
  }
  
  public function setTaskSpec(TaskSpec $taskSpec)
  {
    $this->taskSpec = $taskSpec;
  }
  
  public function getTaskSpec()
  {
    return $this->taskSpec;
  }
}


class_alias(TaskGroup::class, 'Google_Service_Batch_TaskGroup');
