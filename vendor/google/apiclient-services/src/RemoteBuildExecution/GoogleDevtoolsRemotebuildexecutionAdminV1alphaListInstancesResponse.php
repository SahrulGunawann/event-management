<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaListInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $instancesType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance::class;
  protected $instancesDataType = 'array';

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaListInstancesResponse::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaListInstancesResponse');
