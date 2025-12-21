<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ExecutionCapabilities extends \Google\Collection
{
  protected $collection_key = 'supportedNodeProperties';
  public $digestFunction;
  public $execEnabled;
  protected $executionPriorityCapabilitiesType = BuildBazelRemoteExecutionV2PriorityCapabilities::class;
  protected $executionPriorityCapabilitiesDataType = '';
  public $supportedNodeProperties;

  public function setDigestFunction($digestFunction)
  {
    $this->digestFunction = $digestFunction;
  }
  public function getDigestFunction()
  {
    return $this->digestFunction;
  }
  public function setExecEnabled($execEnabled)
  {
    $this->execEnabled = $execEnabled;
  }
  public function getExecEnabled()
  {
    return $this->execEnabled;
  }
  
  public function setExecutionPriorityCapabilities(BuildBazelRemoteExecutionV2PriorityCapabilities $executionPriorityCapabilities)
  {
    $this->executionPriorityCapabilities = $executionPriorityCapabilities;
  }
  
  public function getExecutionPriorityCapabilities()
  {
    return $this->executionPriorityCapabilities;
  }
  public function setSupportedNodeProperties($supportedNodeProperties)
  {
    $this->supportedNodeProperties = $supportedNodeProperties;
  }
  public function getSupportedNodeProperties()
  {
    return $this->supportedNodeProperties;
  }
}


class_alias(BuildBazelRemoteExecutionV2ExecutionCapabilities::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ExecutionCapabilities');
