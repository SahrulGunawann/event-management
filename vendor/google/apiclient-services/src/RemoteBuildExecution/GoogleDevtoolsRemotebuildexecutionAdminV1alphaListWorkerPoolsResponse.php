<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaListWorkerPoolsResponse extends \Google\Collection
{
  protected $collection_key = 'workerPools';
  protected $workerPoolsType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaWorkerPool::class;
  protected $workerPoolsDataType = 'array';

  
  public function setWorkerPools($workerPools)
  {
    $this->workerPools = $workerPools;
  }
  
  public function getWorkerPools()
  {
    return $this->workerPools;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaListWorkerPoolsResponse::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaListWorkerPoolsResponse');
