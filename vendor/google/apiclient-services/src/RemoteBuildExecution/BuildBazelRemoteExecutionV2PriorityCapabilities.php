<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2PriorityCapabilities extends \Google\Collection
{
  protected $collection_key = 'priorities';
  protected $prioritiesType = BuildBazelRemoteExecutionV2PriorityCapabilitiesPriorityRange::class;
  protected $prioritiesDataType = 'array';

  
  public function setPriorities($priorities)
  {
    $this->priorities = $priorities;
  }
  
  public function getPriorities()
  {
    return $this->priorities;
  }
}


class_alias(BuildBazelRemoteExecutionV2PriorityCapabilities::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2PriorityCapabilities');
