<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaCreateInstanceRequest extends \Google\Model
{
  protected $instanceType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance::class;
  protected $instanceDataType = '';
  public $instanceId;
  public $parent;

  
  public function setInstance(GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaCreateInstanceRequest::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaCreateInstanceRequest');
