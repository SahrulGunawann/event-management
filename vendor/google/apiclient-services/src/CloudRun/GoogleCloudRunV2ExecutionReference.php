<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ExecutionReference extends \Google\Model
{
  
  public const COMPLETION_STATUS_COMPLETION_STATUS_UNSPECIFIED = 'COMPLETION_STATUS_UNSPECIFIED';
  
  public const COMPLETION_STATUS_EXECUTION_SUCCEEDED = 'EXECUTION_SUCCEEDED';
  
  public const COMPLETION_STATUS_EXECUTION_FAILED = 'EXECUTION_FAILED';
  
  public const COMPLETION_STATUS_EXECUTION_RUNNING = 'EXECUTION_RUNNING';
  
  public const COMPLETION_STATUS_EXECUTION_PENDING = 'EXECUTION_PENDING';
  
  public const COMPLETION_STATUS_EXECUTION_CANCELLED = 'EXECUTION_CANCELLED';
  
  public $completionStatus;
  
  public $completionTime;
  
  public $createTime;
  
  public $deleteTime;
  
  public $name;

  
  public function setCompletionStatus($completionStatus)
  {
    $this->completionStatus = $completionStatus;
  }
  
  public function getCompletionStatus()
  {
    return $this->completionStatus;
  }
  
  public function setCompletionTime($completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudRunV2ExecutionReference::class, 'Google_Service_CloudRun_GoogleCloudRunV2ExecutionReference');
