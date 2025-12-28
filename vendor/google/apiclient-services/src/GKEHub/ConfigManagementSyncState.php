<?php


namespace Google\Service\GKEHub;

class ConfigManagementSyncState extends \Google\Collection
{
  
  public const CODE_SYNC_CODE_UNSPECIFIED = 'SYNC_CODE_UNSPECIFIED';
  
  public const CODE_SYNCED = 'SYNCED';
  
  public const CODE_PENDING = 'PENDING';
  
  public const CODE_ERROR = 'ERROR';
  
  public const CODE_NOT_CONFIGURED = 'NOT_CONFIGURED';
  
  public const CODE_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const CODE_UNAUTHORIZED = 'UNAUTHORIZED';
  
  public const CODE_UNREACHABLE = 'UNREACHABLE';
  protected $collection_key = 'errors';
  
  public $code;
  protected $errorsType = ConfigManagementSyncError::class;
  protected $errorsDataType = 'array';
  
  public $importToken;
  
  public $lastSync;
  
  public $lastSyncTime;
  
  public $sourceToken;
  
  public $syncToken;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setImportToken($importToken)
  {
    $this->importToken = $importToken;
  }
  
  public function getImportToken()
  {
    return $this->importToken;
  }
  
  public function setLastSync($lastSync)
  {
    $this->lastSync = $lastSync;
  }
  
  public function getLastSync()
  {
    return $this->lastSync;
  }
  
  public function setLastSyncTime($lastSyncTime)
  {
    $this->lastSyncTime = $lastSyncTime;
  }
  
  public function getLastSyncTime()
  {
    return $this->lastSyncTime;
  }
  
  public function setSourceToken($sourceToken)
  {
    $this->sourceToken = $sourceToken;
  }
  
  public function getSourceToken()
  {
    return $this->sourceToken;
  }
  
  public function setSyncToken($syncToken)
  {
    $this->syncToken = $syncToken;
  }
  
  public function getSyncToken()
  {
    return $this->syncToken;
  }
}


class_alias(ConfigManagementSyncState::class, 'Google_Service_GKEHub_ConfigManagementSyncState');
