<?php


namespace Google\Service\CloudRedis;

class DatabaseResourceFeed extends \Google\Model
{
  public const FEED_TYPE_FEEDTYPE_UNSPECIFIED = 'FEEDTYPE_UNSPECIFIED';
  
  public const FEED_TYPE_RESOURCE_METADATA = 'RESOURCE_METADATA';
  
  public const FEED_TYPE_OBSERVABILITY_DATA = 'OBSERVABILITY_DATA';
  
  public const FEED_TYPE_SECURITY_FINDING_DATA = 'SECURITY_FINDING_DATA';
  
  public const FEED_TYPE_RECOMMENDATION_SIGNAL_DATA = 'RECOMMENDATION_SIGNAL_DATA';
  
  public const FEED_TYPE_CONFIG_BASED_SIGNAL_DATA = 'CONFIG_BASED_SIGNAL_DATA';
  
  public const FEED_TYPE_BACKUPDR_METADATA = 'BACKUPDR_METADATA';
  
  public const FEED_TYPE_DATABASE_RESOURCE_SIGNAL_DATA = 'DATABASE_RESOURCE_SIGNAL_DATA';
  protected $backupdrMetadataType = BackupDRMetadata::class;
  protected $backupdrMetadataDataType = '';
  protected $configBasedSignalDataType = ConfigBasedSignalData::class;
  protected $configBasedSignalDataDataType = '';
  protected $databaseResourceSignalDataType = DatabaseResourceSignalData::class;
  protected $databaseResourceSignalDataDataType = '';
  
  public $feedTimestamp;
  
  public $feedType;
  protected $observabilityMetricDataType = ObservabilityMetricData::class;
  protected $observabilityMetricDataDataType = '';
  protected $recommendationSignalDataType = DatabaseResourceRecommendationSignalData::class;
  protected $recommendationSignalDataDataType = '';
  protected $resourceHealthSignalDataType = DatabaseResourceHealthSignalData::class;
  protected $resourceHealthSignalDataDataType = '';
  protected $resourceIdType = DatabaseResourceId::class;
  protected $resourceIdDataType = '';
  protected $resourceMetadataType = DatabaseResourceMetadata::class;
  protected $resourceMetadataDataType = '';
  
  public $skipIngestion;

  
  public function setBackupdrMetadata(BackupDRMetadata $backupdrMetadata)
  {
    $this->backupdrMetadata = $backupdrMetadata;
  }
  
  public function getBackupdrMetadata()
  {
    return $this->backupdrMetadata;
  }
  
  public function setConfigBasedSignalData(ConfigBasedSignalData $configBasedSignalData)
  {
    $this->configBasedSignalData = $configBasedSignalData;
  }
  
  public function getConfigBasedSignalData()
  {
    return $this->configBasedSignalData;
  }
  
  public function setDatabaseResourceSignalData(DatabaseResourceSignalData $databaseResourceSignalData)
  {
    $this->databaseResourceSignalData = $databaseResourceSignalData;
  }
  
  public function getDatabaseResourceSignalData()
  {
    return $this->databaseResourceSignalData;
  }
  
  public function setFeedTimestamp($feedTimestamp)
  {
    $this->feedTimestamp = $feedTimestamp;
  }
  
  public function getFeedTimestamp()
  {
    return $this->feedTimestamp;
  }
  
  public function setFeedType($feedType)
  {
    $this->feedType = $feedType;
  }
  
  public function getFeedType()
  {
    return $this->feedType;
  }
  
  public function setObservabilityMetricData(ObservabilityMetricData $observabilityMetricData)
  {
    $this->observabilityMetricData = $observabilityMetricData;
  }
  
  public function getObservabilityMetricData()
  {
    return $this->observabilityMetricData;
  }
  
  public function setRecommendationSignalData(DatabaseResourceRecommendationSignalData $recommendationSignalData)
  {
    $this->recommendationSignalData = $recommendationSignalData;
  }
  
  public function getRecommendationSignalData()
  {
    return $this->recommendationSignalData;
  }
  
  public function setResourceHealthSignalData(DatabaseResourceHealthSignalData $resourceHealthSignalData)
  {
    $this->resourceHealthSignalData = $resourceHealthSignalData;
  }
  
  public function getResourceHealthSignalData()
  {
    return $this->resourceHealthSignalData;
  }
  
  public function setResourceId(DatabaseResourceId $resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
  }
  
  public function setResourceMetadata(DatabaseResourceMetadata $resourceMetadata)
  {
    $this->resourceMetadata = $resourceMetadata;
  }
  
  public function getResourceMetadata()
  {
    return $this->resourceMetadata;
  }
  
  public function setSkipIngestion($skipIngestion)
  {
    $this->skipIngestion = $skipIngestion;
  }
  
  public function getSkipIngestion()
  {
    return $this->skipIngestion;
  }
}


class_alias(DatabaseResourceFeed::class, 'Google_Service_CloudRedis_DatabaseResourceFeed');
