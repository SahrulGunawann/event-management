<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1IndexOperationMetadata extends \Google\Model
{
  
  public const STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const STATE_INITIALIZING = 'INITIALIZING';
  
  public const STATE_PROCESSING = 'PROCESSING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_FINALIZING = 'FINALIZING';
  
  public const STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $endTime;
  
  public $index;
  protected $progressBytesType = GoogleFirestoreAdminV1Progress::class;
  protected $progressBytesDataType = '';
  protected $progressDocumentsType = GoogleFirestoreAdminV1Progress::class;
  protected $progressDocumentsDataType = '';
  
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
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setProgressBytes(GoogleFirestoreAdminV1Progress $progressBytes)
  {
    $this->progressBytes = $progressBytes;
  }
  
  public function getProgressBytes()
  {
    return $this->progressBytes;
  }
  
  public function setProgressDocuments(GoogleFirestoreAdminV1Progress $progressDocuments)
  {
    $this->progressDocuments = $progressDocuments;
  }
  
  public function getProgressDocuments()
  {
    return $this->progressDocuments;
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


class_alias(GoogleFirestoreAdminV1IndexOperationMetadata::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1IndexOperationMetadata');
