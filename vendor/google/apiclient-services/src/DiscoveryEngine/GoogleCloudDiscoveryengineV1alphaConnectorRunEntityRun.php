<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRun extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_OVERRUN = 'OVERRUN';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_WARNING = 'WARNING';
  
  public const STATE_SKIPPED = 'SKIPPED';
  
  public const SYNC_TYPE_SYNC_TYPE_UNSPECIFIED = 'SYNC_TYPE_UNSPECIFIED';
  
  public const SYNC_TYPE_FULL = 'FULL';
  
  public const SYNC_TYPE_INCREMENTAL = 'INCREMENTAL';
  
  public const SYNC_TYPE_REALTIME = 'REALTIME';
  
  public const SYNC_TYPE_SCALA_SYNC = 'SCALA_SYNC';
  protected $collection_key = 'errors';
  
  public $deletedRecordCount;
  
  public $entityName;
  
  public $errorRecordCount;
  protected $errorsType = GoogleRpcStatus::class;
  protected $errorsDataType = 'array';
  
  public $extractedRecordCount;
  
  public $indexedRecordCount;
  protected $progressType = GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRunProgress::class;
  protected $progressDataType = '';
  
  public $scheduledRecordCount;
  
  public $sourceApiRequestCount;
  
  public $state;
  
  public $stateUpdateTime;
  
  public $statsUpdateTime;
  
  public $syncType;

  
  public function setDeletedRecordCount($deletedRecordCount)
  {
    $this->deletedRecordCount = $deletedRecordCount;
  }
  
  public function getDeletedRecordCount()
  {
    return $this->deletedRecordCount;
  }
  
  public function setEntityName($entityName)
  {
    $this->entityName = $entityName;
  }
  
  public function getEntityName()
  {
    return $this->entityName;
  }
  
  public function setErrorRecordCount($errorRecordCount)
  {
    $this->errorRecordCount = $errorRecordCount;
  }
  
  public function getErrorRecordCount()
  {
    return $this->errorRecordCount;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setExtractedRecordCount($extractedRecordCount)
  {
    $this->extractedRecordCount = $extractedRecordCount;
  }
  
  public function getExtractedRecordCount()
  {
    return $this->extractedRecordCount;
  }
  
  public function setIndexedRecordCount($indexedRecordCount)
  {
    $this->indexedRecordCount = $indexedRecordCount;
  }
  
  public function getIndexedRecordCount()
  {
    return $this->indexedRecordCount;
  }
  
  public function setProgress(GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRunProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setScheduledRecordCount($scheduledRecordCount)
  {
    $this->scheduledRecordCount = $scheduledRecordCount;
  }
  
  public function getScheduledRecordCount()
  {
    return $this->scheduledRecordCount;
  }
  
  public function setSourceApiRequestCount($sourceApiRequestCount)
  {
    $this->sourceApiRequestCount = $sourceApiRequestCount;
  }
  
  public function getSourceApiRequestCount()
  {
    return $this->sourceApiRequestCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateUpdateTime($stateUpdateTime)
  {
    $this->stateUpdateTime = $stateUpdateTime;
  }
  
  public function getStateUpdateTime()
  {
    return $this->stateUpdateTime;
  }
  
  public function setStatsUpdateTime($statsUpdateTime)
  {
    $this->statsUpdateTime = $statsUpdateTime;
  }
  
  public function getStatsUpdateTime()
  {
    return $this->statsUpdateTime;
  }
  
  public function setSyncType($syncType)
  {
    $this->syncType = $syncType;
  }
  
  public function getSyncType()
  {
    return $this->syncType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRun::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRun');
