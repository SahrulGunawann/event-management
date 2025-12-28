<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1RestoreDatabaseMetadata extends \Google\Model
{
  
  public const OPERATION_STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const OPERATION_STATE_INITIALIZING = 'INITIALIZING';
  
  public const OPERATION_STATE_PROCESSING = 'PROCESSING';
  
  public const OPERATION_STATE_CANCELLING = 'CANCELLING';
  
  public const OPERATION_STATE_FINALIZING = 'FINALIZING';
  
  public const OPERATION_STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const OPERATION_STATE_FAILED = 'FAILED';
  
  public const OPERATION_STATE_CANCELLED = 'CANCELLED';
  
  public $backup;
  
  public $database;
  
  public $endTime;
  
  public $operationState;
  protected $progressPercentageType = GoogleFirestoreAdminV1Progress::class;
  protected $progressPercentageDataType = '';
  
  public $startTime;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setOperationState($operationState)
  {
    $this->operationState = $operationState;
  }
  
  public function getOperationState()
  {
    return $this->operationState;
  }
  
  public function setProgressPercentage(GoogleFirestoreAdminV1Progress $progressPercentage)
  {
    $this->progressPercentage = $progressPercentage;
  }
  
  public function getProgressPercentage()
  {
    return $this->progressPercentage;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleFirestoreAdminV1RestoreDatabaseMetadata::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1RestoreDatabaseMetadata');
