<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ExecuteRequest extends \Google\Model
{
  protected $actionDigestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $actionDigestDataType = '';
  protected $executionPolicyType = BuildBazelRemoteExecutionV2ExecutionPolicy::class;
  protected $executionPolicyDataType = '';
  protected $resultsCachePolicyType = BuildBazelRemoteExecutionV2ResultsCachePolicy::class;
  protected $resultsCachePolicyDataType = '';
  public $skipCacheLookup;

  
  public function setActionDigest(BuildBazelRemoteExecutionV2Digest $actionDigest)
  {
    $this->actionDigest = $actionDigest;
  }
  
  public function getActionDigest()
  {
    return $this->actionDigest;
  }
  
  public function setExecutionPolicy(BuildBazelRemoteExecutionV2ExecutionPolicy $executionPolicy)
  {
    $this->executionPolicy = $executionPolicy;
  }
  
  public function getExecutionPolicy()
  {
    return $this->executionPolicy;
  }
  
  public function setResultsCachePolicy(BuildBazelRemoteExecutionV2ResultsCachePolicy $resultsCachePolicy)
  {
    $this->resultsCachePolicy = $resultsCachePolicy;
  }
  
  public function getResultsCachePolicy()
  {
    return $this->resultsCachePolicy;
  }
  public function setSkipCacheLookup($skipCacheLookup)
  {
    $this->skipCacheLookup = $skipCacheLookup;
  }
  public function getSkipCacheLookup()
  {
    return $this->skipCacheLookup;
  }
}


class_alias(BuildBazelRemoteExecutionV2ExecuteRequest::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ExecuteRequest');
