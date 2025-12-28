<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaUpdateInstanceRequest extends \Google\Model
{
  protected $instanceType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance::class;
  protected $instanceDataType = '';
  public $loggingEnabled;
  public $name;
  public $updateMask;

  
  public function setInstance(GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  public function setLoggingEnabled($loggingEnabled)
  {
    $this->loggingEnabled = $loggingEnabled;
  }
  public function getLoggingEnabled()
  {
    return $this->loggingEnabled;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaUpdateInstanceRequest::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaUpdateInstanceRequest');
