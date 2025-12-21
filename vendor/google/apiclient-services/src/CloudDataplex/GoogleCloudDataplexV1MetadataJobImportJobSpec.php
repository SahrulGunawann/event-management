<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobImportJobSpec extends \Google\Model
{
  
  public const ASPECT_SYNC_MODE_SYNC_MODE_UNSPECIFIED = 'SYNC_MODE_UNSPECIFIED';
  
  public const ASPECT_SYNC_MODE_FULL = 'FULL';
  
  public const ASPECT_SYNC_MODE_INCREMENTAL = 'INCREMENTAL';
  
  public const ASPECT_SYNC_MODE_NONE = 'NONE';
  
  public const ENTRY_SYNC_MODE_SYNC_MODE_UNSPECIFIED = 'SYNC_MODE_UNSPECIFIED';
  
  public const ENTRY_SYNC_MODE_FULL = 'FULL';
  
  public const ENTRY_SYNC_MODE_INCREMENTAL = 'INCREMENTAL';
  
  public const ENTRY_SYNC_MODE_NONE = 'NONE';
  
  public const LOG_LEVEL_LOG_LEVEL_UNSPECIFIED = 'LOG_LEVEL_UNSPECIFIED';
  
  public const LOG_LEVEL_DEBUG = 'DEBUG';
  
  public const LOG_LEVEL_INFO = 'INFO';
  
  public $aspectSyncMode;
  
  public $entrySyncMode;
  
  public $logLevel;
  protected $scopeType = GoogleCloudDataplexV1MetadataJobImportJobSpecImportJobScope::class;
  protected $scopeDataType = '';
  
  public $sourceCreateTime;
  
  public $sourceStorageUri;

  
  public function setAspectSyncMode($aspectSyncMode)
  {
    $this->aspectSyncMode = $aspectSyncMode;
  }
  
  public function getAspectSyncMode()
  {
    return $this->aspectSyncMode;
  }
  
  public function setEntrySyncMode($entrySyncMode)
  {
    $this->entrySyncMode = $entrySyncMode;
  }
  
  public function getEntrySyncMode()
  {
    return $this->entrySyncMode;
  }
  
  public function setLogLevel($logLevel)
  {
    $this->logLevel = $logLevel;
  }
  
  public function getLogLevel()
  {
    return $this->logLevel;
  }
  
  public function setScope(GoogleCloudDataplexV1MetadataJobImportJobSpecImportJobScope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSourceCreateTime($sourceCreateTime)
  {
    $this->sourceCreateTime = $sourceCreateTime;
  }
  
  public function getSourceCreateTime()
  {
    return $this->sourceCreateTime;
  }
  
  public function setSourceStorageUri($sourceStorageUri)
  {
    $this->sourceStorageUri = $sourceStorageUri;
  }
  
  public function getSourceStorageUri()
  {
    return $this->sourceStorageUri;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobImportJobSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobImportJobSpec');
