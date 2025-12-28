<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaCreateWorkerPoolRequest extends \Google\Model
{
  public $parent;
  public $poolId;
  protected $workerPoolType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaWorkerPool::class;
  protected $workerPoolDataType = '';

  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  public function getParent()
  {
    return $this->parent;
  }
  public function setPoolId($poolId)
  {
    $this->poolId = $poolId;
  }
  public function getPoolId()
  {
    return $this->poolId;
  }
  
  public function setWorkerPool(GoogleDevtoolsRemotebuildexecutionAdminV1alphaWorkerPool $workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaCreateWorkerPoolRequest::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaCreateWorkerPoolRequest');
