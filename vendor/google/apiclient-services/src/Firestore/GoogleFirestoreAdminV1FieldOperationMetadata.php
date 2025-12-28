<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1FieldOperationMetadata extends \Google\Collection
{
  
  public const STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const STATE_INITIALIZING = 'INITIALIZING';
  
  public const STATE_PROCESSING = 'PROCESSING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_FINALIZING = 'FINALIZING';
  
  public const STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $collection_key = 'indexConfigDeltas';
  
  public $endTime;
  
  public $field;
  protected $indexConfigDeltasType = GoogleFirestoreAdminV1IndexConfigDelta::class;
  protected $indexConfigDeltasDataType = 'array';
  protected $progressBytesType = GoogleFirestoreAdminV1Progress::class;
  protected $progressBytesDataType = '';
  protected $progressDocumentsType = GoogleFirestoreAdminV1Progress::class;
  protected $progressDocumentsDataType = '';
  
  public $startTime;
  
  public $state;
  protected $ttlConfigDeltaType = GoogleFirestoreAdminV1TtlConfigDelta::class;
  protected $ttlConfigDeltaDataType = '';

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setIndexConfigDeltas($indexConfigDeltas)
  {
    $this->indexConfigDeltas = $indexConfigDeltas;
  }
  
  public function getIndexConfigDeltas()
  {
    return $this->indexConfigDeltas;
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
  
  public function setTtlConfigDelta(GoogleFirestoreAdminV1TtlConfigDelta $ttlConfigDelta)
  {
    $this->ttlConfigDelta = $ttlConfigDelta;
  }
  
  public function getTtlConfigDelta()
  {
    return $this->ttlConfigDelta;
  }
}


class_alias(GoogleFirestoreAdminV1FieldOperationMetadata::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1FieldOperationMetadata');
