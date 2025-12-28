<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1CommonMetadata extends \Google\Model
{
  
  public const OPERATION_TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_EXPORT_ENTITIES = 'EXPORT_ENTITIES';
  
  public const OPERATION_TYPE_IMPORT_ENTITIES = 'IMPORT_ENTITIES';
  
  public const OPERATION_TYPE_CREATE_INDEX = 'CREATE_INDEX';
  
  public const OPERATION_TYPE_DELETE_INDEX = 'DELETE_INDEX';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_INITIALIZING = 'INITIALIZING';
  
  public const STATE_PROCESSING = 'PROCESSING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_FINALIZING = 'FINALIZING';
  
  public const STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $endTime;
  
  public $labels;
  
  public $operationType;
  
  public $startTime;
  
  public $state;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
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


class_alias(GoogleDatastoreAdminV1CommonMetadata::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1CommonMetadata');
