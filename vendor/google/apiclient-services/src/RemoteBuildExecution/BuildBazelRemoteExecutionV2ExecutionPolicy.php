<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ExecutionPolicy extends \Google\Model
{
  public $priority;

  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  public function getPriority()
  {
    return $this->priority;
  }
}


class_alias(BuildBazelRemoteExecutionV2ExecutionPolicy::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ExecutionPolicy');
