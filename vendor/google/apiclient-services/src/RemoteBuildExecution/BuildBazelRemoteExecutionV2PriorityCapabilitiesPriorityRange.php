<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2PriorityCapabilitiesPriorityRange extends \Google\Model
{
  public $maxPriority;
  public $minPriority;

  public function setMaxPriority($maxPriority)
  {
    $this->maxPriority = $maxPriority;
  }
  public function getMaxPriority()
  {
    return $this->maxPriority;
  }
  public function setMinPriority($minPriority)
  {
    $this->minPriority = $minPriority;
  }
  public function getMinPriority()
  {
    return $this->minPriority;
  }
}


class_alias(BuildBazelRemoteExecutionV2PriorityCapabilitiesPriorityRange::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2PriorityCapabilitiesPriorityRange');
