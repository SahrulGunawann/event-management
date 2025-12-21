<?php


namespace Google\Service\CloudComposer;

class OperationMetadata extends \Google\Model
{
  
  public const OPERATION_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_CREATE = 'CREATE';
  
  public const OPERATION_TYPE_DELETE = 'DELETE';
  
  public const OPERATION_TYPE_UPDATE = 'UPDATE';
  
  public const OPERATION_TYPE_CHECK = 'CHECK';
  
  public const OPERATION_TYPE_SAVE_SNAPSHOT = 'SAVE_SNAPSHOT';
  
  public const OPERATION_TYPE_LOAD_SNAPSHOT = 'LOAD_SNAPSHOT';
  
  public const OPERATION_TYPE_DATABASE_FAILOVER = 'DATABASE_FAILOVER';
  
  public const OPERATION_TYPE_MIGRATE = 'MIGRATE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  public const STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATE_FAILED = 'FAILED';
  
  public $createTime;
  
  public $endTime;
  
  public $operationType;
  
  public $resource;
  
  public $resourceUuid;
  
  public $state;

  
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
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceUuid($resourceUuid)
  {
    $this->resourceUuid = $resourceUuid;
  }
  
  public function getResourceUuid()
  {
    return $this->resourceUuid;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(OperationMetadata::class, 'Google_Service_CloudComposer_OperationMetadata');
