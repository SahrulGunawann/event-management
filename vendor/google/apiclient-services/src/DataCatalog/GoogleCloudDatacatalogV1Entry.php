<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1Entry extends \Google\Model
{
  
  public const INTEGRATED_SYSTEM_INTEGRATED_SYSTEM_UNSPECIFIED = 'INTEGRATED_SYSTEM_UNSPECIFIED';
  
  public const INTEGRATED_SYSTEM_BIGQUERY = 'BIGQUERY';
  
  public const INTEGRATED_SYSTEM_CLOUD_PUBSUB = 'CLOUD_PUBSUB';
  
  public const INTEGRATED_SYSTEM_DATAPROC_METASTORE = 'DATAPROC_METASTORE';
  
  public const INTEGRATED_SYSTEM_DATAPLEX = 'DATAPLEX';
  
  public const INTEGRATED_SYSTEM_CLOUD_SPANNER = 'CLOUD_SPANNER';
  
  public const INTEGRATED_SYSTEM_CLOUD_BIGTABLE = 'CLOUD_BIGTABLE';
  
  public const INTEGRATED_SYSTEM_CLOUD_SQL = 'CLOUD_SQL';
  
  public const INTEGRATED_SYSTEM_LOOKER = 'LOOKER';
  
  public const INTEGRATED_SYSTEM_VERTEX_AI = 'VERTEX_AI';
  
  public const TYPE_ENTRY_TYPE_UNSPECIFIED = 'ENTRY_TYPE_UNSPECIFIED';
  
  public const TYPE_TABLE = 'TABLE';
  
  public const TYPE_MODEL = 'MODEL';
  
  public const TYPE_DATA_STREAM = 'DATA_STREAM';
  
  public const TYPE_FILESET = 'FILESET';
  
  public const TYPE_CLUSTER = 'CLUSTER';
  
  public const TYPE_DATABASE = 'DATABASE';
  
  public const TYPE_DATA_SOURCE_CONNECTION = 'DATA_SOURCE_CONNECTION';
  
  public const TYPE_ROUTINE = 'ROUTINE';
  
  public const TYPE_LAKE = 'LAKE';
  
  public const TYPE_ZONE = 'ZONE';
  
  public const TYPE_SERVICE = 'SERVICE';
  
  public const TYPE_DATABASE_SCHEMA = 'DATABASE_SCHEMA';
  
  public const TYPE_DASHBOARD = 'DASHBOARD';
  
  public const TYPE_EXPLORE = 'EXPLORE';
  
  public const TYPE_LOOK = 'LOOK';
  
  public const TYPE_FEATURE_ONLINE_STORE = 'FEATURE_ONLINE_STORE';
  
  public const TYPE_FEATURE_VIEW = 'FEATURE_VIEW';
  
  public const TYPE_FEATURE_GROUP = 'FEATURE_GROUP';
  
  public const TYPE_GRAPH = 'GRAPH';
  protected $bigqueryDateShardedSpecType = GoogleCloudDatacatalogV1BigQueryDateShardedSpec::class;
  protected $bigqueryDateShardedSpecDataType = '';
  protected $bigqueryTableSpecType = GoogleCloudDatacatalogV1BigQueryTableSpec::class;
  protected $bigqueryTableSpecDataType = '';
  protected $businessContextType = GoogleCloudDatacatalogV1BusinessContext::class;
  protected $businessContextDataType = '';
  protected $cloudBigtableSystemSpecType = GoogleCloudDatacatalogV1CloudBigtableSystemSpec::class;
  protected $cloudBigtableSystemSpecDataType = '';
  protected $dataSourceType = GoogleCloudDatacatalogV1DataSource::class;
  protected $dataSourceDataType = '';
  protected $dataSourceConnectionSpecType = GoogleCloudDatacatalogV1DataSourceConnectionSpec::class;
  protected $dataSourceConnectionSpecDataType = '';
  protected $databaseTableSpecType = GoogleCloudDatacatalogV1DatabaseTableSpec::class;
  protected $databaseTableSpecDataType = '';
  protected $datasetSpecType = GoogleCloudDatacatalogV1DatasetSpec::class;
  protected $datasetSpecDataType = '';
  
  public $description;
  
  public $displayName;
  protected $featureOnlineStoreSpecType = GoogleCloudDatacatalogV1FeatureOnlineStoreSpec::class;
  protected $featureOnlineStoreSpecDataType = '';
  protected $filesetSpecType = GoogleCloudDatacatalogV1FilesetSpec::class;
  protected $filesetSpecDataType = '';
  
  public $fullyQualifiedName;
  protected $gcsFilesetSpecType = GoogleCloudDatacatalogV1GcsFilesetSpec::class;
  protected $gcsFilesetSpecDataType = '';
  protected $graphSpecType = GoogleCloudDatacatalogV1GraphSpec::class;
  protected $graphSpecDataType = '';
  
  public $integratedSystem;
  
  public $labels;
  
  public $linkedResource;
  protected $lookerSystemSpecType = GoogleCloudDatacatalogV1LookerSystemSpec::class;
  protected $lookerSystemSpecDataType = '';
  protected $modelSpecType = GoogleCloudDatacatalogV1ModelSpec::class;
  protected $modelSpecDataType = '';
  
  public $name;
  protected $personalDetailsType = GoogleCloudDatacatalogV1PersonalDetails::class;
  protected $personalDetailsDataType = '';
  protected $routineSpecType = GoogleCloudDatacatalogV1RoutineSpec::class;
  protected $routineSpecDataType = '';
  protected $schemaType = GoogleCloudDatacatalogV1Schema::class;
  protected $schemaDataType = '';
  protected $serviceSpecType = GoogleCloudDatacatalogV1ServiceSpec::class;
  protected $serviceSpecDataType = '';
  protected $sourceSystemTimestampsType = GoogleCloudDatacatalogV1SystemTimestamps::class;
  protected $sourceSystemTimestampsDataType = '';
  protected $sqlDatabaseSystemSpecType = GoogleCloudDatacatalogV1SqlDatabaseSystemSpec::class;
  protected $sqlDatabaseSystemSpecDataType = '';
  
  public $type;
  protected $usageSignalType = GoogleCloudDatacatalogV1UsageSignal::class;
  protected $usageSignalDataType = '';
  
  public $userSpecifiedSystem;
  
  public $userSpecifiedType;

  
  public function setBigqueryDateShardedSpec(GoogleCloudDatacatalogV1BigQueryDateShardedSpec $bigqueryDateShardedSpec)
  {
    $this->bigqueryDateShardedSpec = $bigqueryDateShardedSpec;
  }
  
  public function getBigqueryDateShardedSpec()
  {
    return $this->bigqueryDateShardedSpec;
  }
  
  public function setBigqueryTableSpec(GoogleCloudDatacatalogV1BigQueryTableSpec $bigqueryTableSpec)
  {
    $this->bigqueryTableSpec = $bigqueryTableSpec;
  }
  
  public function getBigqueryTableSpec()
  {
    return $this->bigqueryTableSpec;
  }
  
  public function setBusinessContext(GoogleCloudDatacatalogV1BusinessContext $businessContext)
  {
    $this->businessContext = $businessContext;
  }
  
  public function getBusinessContext()
  {
    return $this->businessContext;
  }
  
  public function setCloudBigtableSystemSpec(GoogleCloudDatacatalogV1CloudBigtableSystemSpec $cloudBigtableSystemSpec)
  {
    $this->cloudBigtableSystemSpec = $cloudBigtableSystemSpec;
  }
  
  public function getCloudBigtableSystemSpec()
  {
    return $this->cloudBigtableSystemSpec;
  }
  
  public function setDataSource(GoogleCloudDatacatalogV1DataSource $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDataSourceConnectionSpec(GoogleCloudDatacatalogV1DataSourceConnectionSpec $dataSourceConnectionSpec)
  {
    $this->dataSourceConnectionSpec = $dataSourceConnectionSpec;
  }
  
  public function getDataSourceConnectionSpec()
  {
    return $this->dataSourceConnectionSpec;
  }
  
  public function setDatabaseTableSpec(GoogleCloudDatacatalogV1DatabaseTableSpec $databaseTableSpec)
  {
    $this->databaseTableSpec = $databaseTableSpec;
  }
  
  public function getDatabaseTableSpec()
  {
    return $this->databaseTableSpec;
  }
  
  public function setDatasetSpec(GoogleCloudDatacatalogV1DatasetSpec $datasetSpec)
  {
    $this->datasetSpec = $datasetSpec;
  }
  
  public function getDatasetSpec()
  {
    return $this->datasetSpec;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFeatureOnlineStoreSpec(GoogleCloudDatacatalogV1FeatureOnlineStoreSpec $featureOnlineStoreSpec)
  {
    $this->featureOnlineStoreSpec = $featureOnlineStoreSpec;
  }
  
  public function getFeatureOnlineStoreSpec()
  {
    return $this->featureOnlineStoreSpec;
  }
  
  public function setFilesetSpec(GoogleCloudDatacatalogV1FilesetSpec $filesetSpec)
  {
    $this->filesetSpec = $filesetSpec;
  }
  
  public function getFilesetSpec()
  {
    return $this->filesetSpec;
  }
  
  public function setFullyQualifiedName($fullyQualifiedName)
  {
    $this->fullyQualifiedName = $fullyQualifiedName;
  }
  
  public function getFullyQualifiedName()
  {
    return $this->fullyQualifiedName;
  }
  
  public function setGcsFilesetSpec(GoogleCloudDatacatalogV1GcsFilesetSpec $gcsFilesetSpec)
  {
    $this->gcsFilesetSpec = $gcsFilesetSpec;
  }
  
  public function getGcsFilesetSpec()
  {
    return $this->gcsFilesetSpec;
  }
  
  public function setGraphSpec(GoogleCloudDatacatalogV1GraphSpec $graphSpec)
  {
    $this->graphSpec = $graphSpec;
  }
  
  public function getGraphSpec()
  {
    return $this->graphSpec;
  }
  
  public function setIntegratedSystem($integratedSystem)
  {
    $this->integratedSystem = $integratedSystem;
  }
  
  public function getIntegratedSystem()
  {
    return $this->integratedSystem;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLinkedResource($linkedResource)
  {
    $this->linkedResource = $linkedResource;
  }
  
  public function getLinkedResource()
  {
    return $this->linkedResource;
  }
  
  public function setLookerSystemSpec(GoogleCloudDatacatalogV1LookerSystemSpec $lookerSystemSpec)
  {
    $this->lookerSystemSpec = $lookerSystemSpec;
  }
  
  public function getLookerSystemSpec()
  {
    return $this->lookerSystemSpec;
  }
  
  public function setModelSpec(GoogleCloudDatacatalogV1ModelSpec $modelSpec)
  {
    $this->modelSpec = $modelSpec;
  }
  
  public function getModelSpec()
  {
    return $this->modelSpec;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPersonalDetails(GoogleCloudDatacatalogV1PersonalDetails $personalDetails)
  {
    $this->personalDetails = $personalDetails;
  }
  
  public function getPersonalDetails()
  {
    return $this->personalDetails;
  }
  
  public function setRoutineSpec(GoogleCloudDatacatalogV1RoutineSpec $routineSpec)
  {
    $this->routineSpec = $routineSpec;
  }
  
  public function getRoutineSpec()
  {
    return $this->routineSpec;
  }
  
  public function setSchema(GoogleCloudDatacatalogV1Schema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setServiceSpec(GoogleCloudDatacatalogV1ServiceSpec $serviceSpec)
  {
    $this->serviceSpec = $serviceSpec;
  }
  
  public function getServiceSpec()
  {
    return $this->serviceSpec;
  }
  
  public function setSourceSystemTimestamps(GoogleCloudDatacatalogV1SystemTimestamps $sourceSystemTimestamps)
  {
    $this->sourceSystemTimestamps = $sourceSystemTimestamps;
  }
  
  public function getSourceSystemTimestamps()
  {
    return $this->sourceSystemTimestamps;
  }
  
  public function setSqlDatabaseSystemSpec(GoogleCloudDatacatalogV1SqlDatabaseSystemSpec $sqlDatabaseSystemSpec)
  {
    $this->sqlDatabaseSystemSpec = $sqlDatabaseSystemSpec;
  }
  
  public function getSqlDatabaseSystemSpec()
  {
    return $this->sqlDatabaseSystemSpec;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUsageSignal(GoogleCloudDatacatalogV1UsageSignal $usageSignal)
  {
    $this->usageSignal = $usageSignal;
  }
  
  public function getUsageSignal()
  {
    return $this->usageSignal;
  }
  
  public function setUserSpecifiedSystem($userSpecifiedSystem)
  {
    $this->userSpecifiedSystem = $userSpecifiedSystem;
  }
  
  public function getUserSpecifiedSystem()
  {
    return $this->userSpecifiedSystem;
  }
  
  public function setUserSpecifiedType($userSpecifiedType)
  {
    $this->userSpecifiedType = $userSpecifiedType;
  }
  
  public function getUserSpecifiedType()
  {
    return $this->userSpecifiedType;
  }
}


class_alias(GoogleCloudDatacatalogV1Entry::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1Entry');
