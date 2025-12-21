<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ExportDocumentsMetadata extends \Google\Collection
{
  
  public const OPERATION_STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const OPERATION_STATE_INITIALIZING = 'INITIALIZING';
  
  public const OPERATION_STATE_PROCESSING = 'PROCESSING';
  
  public const OPERATION_STATE_CANCELLING = 'CANCELLING';
  
  public const OPERATION_STATE_FINALIZING = 'FINALIZING';
  
  public const OPERATION_STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const OPERATION_STATE_FAILED = 'FAILED';
  
  public const OPERATION_STATE_CANCELLED = 'CANCELLED';
  protected $collection_key = 'namespaceIds';
  
  public $collectionIds;
  
  public $endTime;
  
  public $namespaceIds;
  
  public $operationState;
  
  public $outputUriPrefix;
  protected $progressBytesType = GoogleFirestoreAdminV1Progress::class;
  protected $progressBytesDataType = '';
  protected $progressDocumentsType = GoogleFirestoreAdminV1Progress::class;
  protected $progressDocumentsDataType = '';
  
  public $snapshotTime;
  
  public $startTime;

  
  public function setCollectionIds($collectionIds)
  {
    $this->collectionIds = $collectionIds;
  }
  
  public function getCollectionIds()
  {
    return $this->collectionIds;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setNamespaceIds($namespaceIds)
  {
    $this->namespaceIds = $namespaceIds;
  }
  
  public function getNamespaceIds()
  {
    return $this->namespaceIds;
  }
  
  public function setOperationState($operationState)
  {
    $this->operationState = $operationState;
  }
  
  public function getOperationState()
  {
    return $this->operationState;
  }
  
  public function setOutputUriPrefix($outputUriPrefix)
  {
    $this->outputUriPrefix = $outputUriPrefix;
  }
  
  public function getOutputUriPrefix()
  {
    return $this->outputUriPrefix;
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
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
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


class_alias(GoogleFirestoreAdminV1ExportDocumentsMetadata::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ExportDocumentsMetadata');
