<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ActionCacheUpdateCapabilities extends \Google\Model
{
  public $updateEnabled;

  public function setUpdateEnabled($updateEnabled)
  {
    $this->updateEnabled = $updateEnabled;
  }
  public function getUpdateEnabled()
  {
    return $this->updateEnabled;
  }
}


class_alias(BuildBazelRemoteExecutionV2ActionCacheUpdateCapabilities::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ActionCacheUpdateCapabilities');
