<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ResultsCachePolicy extends \Google\Model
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


class_alias(BuildBazelRemoteExecutionV2ResultsCachePolicy::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ResultsCachePolicy');
