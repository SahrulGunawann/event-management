<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainDatabaseResourceFeed extends \Google\Model
{
  public const FEED_TYPE_FEEDTYPE_UNSPECIFIED = 'FEEDTYPE_UNSPECIFIED';
  
  public const FEED_TYPE_RESOURCE_METADATA = 'RESOURCE_METADATA';
  
  public const FEED_TYPE_OBSERVABILITY_DATA = 'OBSERVABILITY_DATA';
  
  public const FEED_TYPE_SECURITY_FINDING_DATA = 'SECURITY_FINDING_DATA';
  
  public const FEED_TYPE_RECOMMENDATION_SIGNAL_DATA = 'RECOMMENDATION_SIGNAL_DATA';
  
  public const FEED_TYPE_CONFIG_BASED_SIGNAL_DATA = 'CONFIG_BASED_SIGNAL_DATA';
  
  public const FEED_TYPE_BACKUPDR_METADATA = 'BACKUPDR_METADATA';
  
  public const FEED_TYPE_DATABASE_RESOURCE_SIGNAL_DATA = 'DATABASE_RESOURCE_SIGNAL_DATA';
  
  public const FEED_TYPE_BIGQUERY_RESOURCE_METADATA = 'BIGQUERY_RESOURCE_METADATA';
  protected $backupdrMetadataType = StorageDatabasecenterPartnerapiV1mainBackupDRMetadata::class;
  protected $backupdrMetadataDataType = '';
  protected $bigqueryResourceMetadataType = StorageDatabasecenterPartnerapiV1mainBigQueryResourceMetadata::class;
  protected $bigqueryResourceMetadataDataType = '';
  protected $configBasedSignalDataType = StorageDatabasecenterPartnerapiV1mainConfigBasedSignalData::class;
  protected $configBasedSignalDataDataType = '';
  protected $databaseResourceSignalDataType = StorageDatabasecenterPartnerapiV1mainDatabaseResourceSignalData::class;
  protected $databaseResourceSignalDataDataType = '';
  
  public $feedTimestamp;
  
  public $feedType;
  protected $observabilityMetricDataType = StorageDatabasecenterPartnerapiV1mainObservabilityMetricData::class;
  protected $observabilityMetricDataDataType = '';
  protected $recommendationSignalDataType = StorageDatabasecenterPartnerapiV1mainDatabaseResourceRecommendationSignalData::class;
  protected $recommendationSignalDataDataType = '';
  protected $resourceHealthSignalDataType = StorageDatabasecenterPartnerapiV1mainDatabaseResourceHealthSignalData::class;
  protected $resourceHealthSignalDataDataType = '';
  protected $resourceIdType = StorageDatabasecenterPartnerapiV1mainDatabaseResourceId::class;
  protected $resourceIdDataType = '';
  protected $resourceMetadataType = StorageDatabasecenterPartnerapiV1mainDatabaseResourceMetadata::class;
  protected $resourceMetadataDataType = '';
  
  public $skipIngestion;

  
  public function setBackupdrMetadata(StorageDatabasecenterPartnerapiV1mainBackupDRMetadata $backupdrMetadata)
  {
    $this->backupdrMetadata = $backupdrMetadata;
  }
  
  public function getBackupdrMetadata()
  {
    return $this->backupdrMetadata;
  }
  
  public function setBigqueryResourceMetadata(StorageDatabasecenterPartnerapiV1mainBigQueryResourceMetadata $bigqueryResourceMetadata)
  {
    $this->bigqueryResourceMetadata = $bigqueryResourceMetadata;
  }
  
  public function getBigqueryResourceMetadata()
  {
    return $this->bigqueryResourceMetadata;
  }
  
  public function setConfigBasedSignalData(StorageDatabasecenterPartnerapiV1mainConfigBasedSignalData $configBasedSignalData)
  {
    $this->configBasedSignalData = $configBasedSignalData;
  }
  
  public function getConfigBasedSignalData()
  {
    return $this->configBasedSignalData;
  }
  
  public function setDatabaseResourceSignalData(StorageDatabasecenterPartnerapiV1mainDatabaseResourceSignalData $databaseResourceSignalData)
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
  
  public function setObservabilityMetricData(StorageDatabasecenterPartnerapiV1mainObservabilityMetricData $observabilityMetricData)
  {
    $this->observabilityMetricData = $observabilityMetricData;
  }
  
  public function getObservabilityMetricData()
  {
    return $this->observabilityMetricData;
  }
  
  public function setRecommendationSignalData(StorageDatabasecenterPartnerapiV1mainDatabaseResourceRecommendationSignalData $recommendationSignalData)
  {
    $this->recommendationSignalData = $recommendationSignalData;
  }
  
  public function getRecommendationSignalData()
  {
    return $this->recommendationSignalData;
  }
  
  public function setResourceHealthSignalData(StorageDatabasecenterPartnerapiV1mainDatabaseResourceHealthSignalData $resourceHealthSignalData)
  {
    $this->resourceHealthSignalData = $resourceHealthSignalData;
  }
  
  public function getResourceHealthSignalData()
  {
    return $this->resourceHealthSignalData;
  }
  
  public function setResourceId(StorageDatabasecenterPartnerapiV1mainDatabaseResourceId $resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
  }
  
  public function setResourceMetadata(StorageDatabasecenterPartnerapiV1mainDatabaseResourceMetadata $resourceMetadata)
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


class_alias(StorageDatabasecenterPartnerapiV1mainDatabaseResourceFeed::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainDatabaseResourceFeed');
