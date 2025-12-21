<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ToolDetails extends \Google\Model
{
  public $toolName;
  public $toolVersion;

  public function setToolName($toolName)
  {
    $this->toolName = $toolName;
  }
  public function getToolName()
  {
    return $this->toolName;
  }
  public function setToolVersion($toolVersion)
  {
    $this->toolVersion = $toolVersion;
  }
  public function getToolVersion()
  {
    return $this->toolVersion;
  }
}


class_alias(BuildBazelRemoteExecutionV2ToolDetails::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ToolDetails');
