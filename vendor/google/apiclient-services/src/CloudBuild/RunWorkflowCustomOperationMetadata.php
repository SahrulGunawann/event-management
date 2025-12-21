<?php


namespace Google\Service\CloudBuild;

class RunWorkflowCustomOperationMetadata extends \Google\Model
{
  
  public $apiVersion;
  
  public $createTime;
  
  public $endTime;
  
  public $pipelineRunId;
  
  public $requestedCancellation;
  
  public $target;
  
  public $verb;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setPipelineRunId($pipelineRunId)
  {
    $this->pipelineRunId = $pipelineRunId;
  }
  
  public function getPipelineRunId()
  {
    return $this->pipelineRunId;
  }
  
  public function setRequestedCancellation($requestedCancellation)
  {
    $this->requestedCancellation = $requestedCancellation;
  }
  
  public function getRequestedCancellation()
  {
    return $this->requestedCancellation;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  
  public function getVerb()
  {
    return $this->verb;
  }
}


class_alias(RunWorkflowCustomOperationMetadata::class, 'Google_Service_CloudBuild_RunWorkflowCustomOperationMetadata');
