<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaUpdateWorkerPoolRequest extends \Google\Model
{
  public $updateMask;
  protected $workerPoolType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaWorkerPool::class;
  protected $workerPoolDataType = '';

  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  public function getUpdateMask()
  {
    return $this->updateMask;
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


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaUpdateWorkerPoolRequest::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaUpdateWorkerPoolRequest');
