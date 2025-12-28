<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaAcceleratorConfig extends \Google\Model
{
  public $acceleratorCount;
  public $acceleratorType;

  public function setAcceleratorCount($acceleratorCount)
  {
    $this->acceleratorCount = $acceleratorCount;
  }
  public function getAcceleratorCount()
  {
    return $this->acceleratorCount;
  }
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaAcceleratorConfig::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaAcceleratorConfig');
