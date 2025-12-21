<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1OperationMetadata extends \Google\Collection
{
  public const OPERATION_TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  public const OPERATION_TYPE_INSERT = 'INSERT';
  public const OPERATION_TYPE_DELETE = 'DELETE';
  public const OPERATION_TYPE_UPDATE = 'UPDATE';
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  public const STATE_FINISHED = 'FINISHED';
  protected $collection_key = 'warnings';
  
  public $operationType;
  protected $progressType = GoogleCloudApigeeV1OperationMetadataProgress::class;
  protected $progressDataType = '';
  
  public $state;
  
  public $targetResourceName;
  
  public $warnings;

  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setProgress(GoogleCloudApigeeV1OperationMetadataProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetResourceName($targetResourceName)
  {
    $this->targetResourceName = $targetResourceName;
  }
  
  public function getTargetResourceName()
  {
    return $this->targetResourceName;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(GoogleCloudApigeeV1OperationMetadata::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OperationMetadata');
