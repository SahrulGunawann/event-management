<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2CommandEnvironmentVariable extends \Google\Model
{
  public $name;
  public $value;

  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(BuildBazelRemoteExecutionV2CommandEnvironmentVariable::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2CommandEnvironmentVariable');
