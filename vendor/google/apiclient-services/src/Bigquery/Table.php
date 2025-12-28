<?php


namespace Google\Service\Bigquery;

class Table extends \Google\Collection
{
  
  public const DEFAULT_ROUNDING_MODE_ROUNDING_MODE_UNSPECIFIED = 'ROUNDING_MODE_UNSPECIFIED';
  
  public const DEFAULT_ROUNDING_MODE_ROUND_HALF_AWAY_FROM_ZERO = 'ROUND_HALF_AWAY_FROM_ZERO';
  
  public const DEFAULT_ROUNDING_MODE_ROUND_HALF_EVEN = 'ROUND_HALF_EVEN';
  
  public const MANAGED_TABLE_TYPE_MANAGED_TABLE_TYPE_UNSPECIFIED = 'MANAGED_TABLE_TYPE_UNSPECIFIED';
  
  public const MANAGED_TABLE_TYPE_NATIVE = 'NATIVE';
  
  public const MANAGED_TABLE_TYPE_BIGLAKE = 'BIGLAKE';
  protected $collection_key = 'replicas';
  protected $biglakeConfigurationType = BigLakeConfiguration::class;
  protected $biglakeConfigurationDataType = '';
  protected $cloneDefinitionType = CloneDefinition::class;
  protected $cloneDefinitionDataType = '';
  protected $clusteringType = Clustering::class;
  protected $clusteringDataType = '';
  
  public $creationTime;
  
  public $defaultCollation;
  
  public $defaultRoundingMode;
  
  public $description;
  protected $encryptionConfigurationType = EncryptionConfiguration::class;
  protected $encryptionConfigurationDataType = '';
  
  public $etag;
  
  public $expirationTime;
  protected $externalCatalogTableOptionsType = ExternalCatalogTableOptions::class;
  protected $externalCatalogTableOptionsDataType = '';
  protected $externalDataConfigurationType = ExternalDataConfiguration::class;
  protected $externalDataConfigurationDataType = '';
  
  public $friendlyName;
  
  public $id;
  
  public $kind;
  
  public $labels;
  
  public $lastModifiedTime;
  
  public $location;
  
  public $managedTableType;
  protected $materializedViewType = MaterializedViewDefinition::class;
  protected $materializedViewDataType = '';
  protected $materializedViewStatusType = MaterializedViewStatus::class;
  protected $materializedViewStatusDataType = '';
  
  public $maxStaleness;
  protected $modelType = ModelDefinition::class;
  protected $modelDataType = '';
  
  public $numActiveLogicalBytes;
  
  public $numActivePhysicalBytes;
  
  public $numBytes;
  
  public $numCurrentPhysicalBytes;
  
  public $numLongTermBytes;
  
  public $numLongTermLogicalBytes;
  
  public $numLongTermPhysicalBytes;
  
  public $numPartitions;
  
  public $numPhysicalBytes;
  
  public $numRows;
  
  public $numTimeTravelPhysicalBytes;
  
  public $numTotalLogicalBytes;
  
  public $numTotalPhysicalBytes;
  protected $partitionDefinitionType = PartitioningDefinition::class;
  protected $partitionDefinitionDataType = '';
  protected $rangePartitioningType = RangePartitioning::class;
  protected $rangePartitioningDataType = '';
  protected $replicasType = TableReference::class;
  protected $replicasDataType = 'array';
  
  public $requirePartitionFilter;
  
  public $resourceTags;
  protected $restrictionsType = RestrictionConfig::class;
  protected $restrictionsDataType = '';
  protected $schemaType = TableSchema::class;
  protected $schemaDataType = '';
  
  public $selfLink;
  protected $snapshotDefinitionType = SnapshotDefinition::class;
  protected $snapshotDefinitionDataType = '';
  protected $streamingBufferType = Streamingbuffer::class;
  protected $streamingBufferDataType = '';
  protected $tableConstraintsType = TableConstraints::class;
  protected $tableConstraintsDataType = '';
  protected $tableReferenceType = TableReference::class;
  protected $tableReferenceDataType = '';
  protected $tableReplicationInfoType = TableReplicationInfo::class;
  protected $tableReplicationInfoDataType = '';
  protected $timePartitioningType = TimePartitioning::class;
  protected $timePartitioningDataType = '';
  
  public $type;
  protected $viewType = ViewDefinition::class;
  protected $viewDataType = '';

  
  public function setBiglakeConfiguration(BigLakeConfiguration $biglakeConfiguration)
  {
    $this->biglakeConfiguration = $biglakeConfiguration;
  }
  
  public function getBiglakeConfiguration()
  {
    return $this->biglakeConfiguration;
  }
  
  public function setCloneDefinition(CloneDefinition $cloneDefinition)
  {
    $this->cloneDefinition = $cloneDefinition;
  }
  
  public function getCloneDefinition()
  {
    return $this->cloneDefinition;
  }
  
  public function setClustering(Clustering $clustering)
  {
    $this->clustering = $clustering;
  }
  
  public function getClustering()
  {
    return $this->clustering;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDefaultCollation($defaultCollation)
  {
    $this->defaultCollation = $defaultCollation;
  }
  
  public function getDefaultCollation()
  {
    return $this->defaultCollation;
  }
  
  public function setDefaultRoundingMode($defaultRoundingMode)
  {
    $this->defaultRoundingMode = $defaultRoundingMode;
  }
  
  public function getDefaultRoundingMode()
  {
    return $this->defaultRoundingMode;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryptionConfiguration(EncryptionConfiguration $encryptionConfiguration)
  {
    $this->encryptionConfiguration = $encryptionConfiguration;
  }
  
  public function getEncryptionConfiguration()
  {
    return $this->encryptionConfiguration;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setExternalCatalogTableOptions(ExternalCatalogTableOptions $externalCatalogTableOptions)
  {
    $this->externalCatalogTableOptions = $externalCatalogTableOptions;
  }
  
  public function getExternalCatalogTableOptions()
  {
    return $this->externalCatalogTableOptions;
  }
  
  public function setExternalDataConfiguration(ExternalDataConfiguration $externalDataConfiguration)
  {
    $this->externalDataConfiguration = $externalDataConfiguration;
  }
  
  public function getExternalDataConfiguration()
  {
    return $this->externalDataConfiguration;
  }
  
  public function setFriendlyName($friendlyName)
  {
    $this->friendlyName = $friendlyName;
  }
  
  public function getFriendlyName()
  {
    return $this->friendlyName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setManagedTableType($managedTableType)
  {
    $this->managedTableType = $managedTableType;
  }
  
  public function getManagedTableType()
  {
    return $this->managedTableType;
  }
  
  public function setMaterializedView(MaterializedViewDefinition $materializedView)
  {
    $this->materializedView = $materializedView;
  }
  
  public function getMaterializedView()
  {
    return $this->materializedView;
  }
  
  public function setMaterializedViewStatus(MaterializedViewStatus $materializedViewStatus)
  {
    $this->materializedViewStatus = $materializedViewStatus;
  }
  
  public function getMaterializedViewStatus()
  {
    return $this->materializedViewStatus;
  }
  
  public function setMaxStaleness($maxStaleness)
  {
    $this->maxStaleness = $maxStaleness;
  }
  
  public function getMaxStaleness()
  {
    return $this->maxStaleness;
  }
  
  public function setModel(ModelDefinition $model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setNumActiveLogicalBytes($numActiveLogicalBytes)
  {
    $this->numActiveLogicalBytes = $numActiveLogicalBytes;
  }
  
  public function getNumActiveLogicalBytes()
  {
    return $this->numActiveLogicalBytes;
  }
  
  public function setNumActivePhysicalBytes($numActivePhysicalBytes)
  {
    $this->numActivePhysicalBytes = $numActivePhysicalBytes;
  }
  
  public function getNumActivePhysicalBytes()
  {
    return $this->numActivePhysicalBytes;
  }
  
  public function setNumBytes($numBytes)
  {
    $this->numBytes = $numBytes;
  }
  
  public function getNumBytes()
  {
    return $this->numBytes;
  }
  
  public function setNumCurrentPhysicalBytes($numCurrentPhysicalBytes)
  {
    $this->numCurrentPhysicalBytes = $numCurrentPhysicalBytes;
  }
  
  public function getNumCurrentPhysicalBytes()
  {
    return $this->numCurrentPhysicalBytes;
  }
  
  public function setNumLongTermBytes($numLongTermBytes)
  {
    $this->numLongTermBytes = $numLongTermBytes;
  }
  
  public function getNumLongTermBytes()
  {
    return $this->numLongTermBytes;
  }
  
  public function setNumLongTermLogicalBytes($numLongTermLogicalBytes)
  {
    $this->numLongTermLogicalBytes = $numLongTermLogicalBytes;
  }
  
  public function getNumLongTermLogicalBytes()
  {
    return $this->numLongTermLogicalBytes;
  }
  
  public function setNumLongTermPhysicalBytes($numLongTermPhysicalBytes)
  {
    $this->numLongTermPhysicalBytes = $numLongTermPhysicalBytes;
  }
  
  public function getNumLongTermPhysicalBytes()
  {
    return $this->numLongTermPhysicalBytes;
  }
  
  public function setNumPartitions($numPartitions)
  {
    $this->numPartitions = $numPartitions;
  }
  
  public function getNumPartitions()
  {
    return $this->numPartitions;
  }
  
  public function setNumPhysicalBytes($numPhysicalBytes)
  {
    $this->numPhysicalBytes = $numPhysicalBytes;
  }
  
  public function getNumPhysicalBytes()
  {
    return $this->numPhysicalBytes;
  }
  
  public function setNumRows($numRows)
  {
    $this->numRows = $numRows;
  }
  
  public function getNumRows()
  {
    return $this->numRows;
  }
  
  public function setNumTimeTravelPhysicalBytes($numTimeTravelPhysicalBytes)
  {
    $this->numTimeTravelPhysicalBytes = $numTimeTravelPhysicalBytes;
  }
  
  public function getNumTimeTravelPhysicalBytes()
  {
    return $this->numTimeTravelPhysicalBytes;
  }
  
  public function setNumTotalLogicalBytes($numTotalLogicalBytes)
  {
    $this->numTotalLogicalBytes = $numTotalLogicalBytes;
  }
  
  public function getNumTotalLogicalBytes()
  {
    return $this->numTotalLogicalBytes;
  }
  
  public function setNumTotalPhysicalBytes($numTotalPhysicalBytes)
  {
    $this->numTotalPhysicalBytes = $numTotalPhysicalBytes;
  }
  
  public function getNumTotalPhysicalBytes()
  {
    return $this->numTotalPhysicalBytes;
  }
  
  public function setPartitionDefinition(PartitioningDefinition $partitionDefinition)
  {
    $this->partitionDefinition = $partitionDefinition;
  }
  
  public function getPartitionDefinition()
  {
    return $this->partitionDefinition;
  }
  
  public function setRangePartitioning(RangePartitioning $rangePartitioning)
  {
    $this->rangePartitioning = $rangePartitioning;
  }
  
  public function getRangePartitioning()
  {
    return $this->rangePartitioning;
  }
  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
  
  public function setRequirePartitionFilter($requirePartitionFilter)
  {
    $this->requirePartitionFilter = $requirePartitionFilter;
  }
  
  public function getRequirePartitionFilter()
  {
    return $this->requirePartitionFilter;
  }
  
  public function setResourceTags($resourceTags)
  {
    $this->resourceTags = $resourceTags;
  }
  
  public function getResourceTags()
  {
    return $this->resourceTags;
  }
  
  public function setRestrictions(RestrictionConfig $restrictions)
  {
    $this->restrictions = $restrictions;
  }
  
  public function getRestrictions()
  {
    return $this->restrictions;
  }
  
  public function setSchema(TableSchema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSnapshotDefinition(SnapshotDefinition $snapshotDefinition)
  {
    $this->snapshotDefinition = $snapshotDefinition;
  }
  
  public function getSnapshotDefinition()
  {
    return $this->snapshotDefinition;
  }
  
  public function setStreamingBuffer(Streamingbuffer $streamingBuffer)
  {
    $this->streamingBuffer = $streamingBuffer;
  }
  
  public function getStreamingBuffer()
  {
    return $this->streamingBuffer;
  }
  
  public function setTableConstraints(TableConstraints $tableConstraints)
  {
    $this->tableConstraints = $tableConstraints;
  }
  
  public function getTableConstraints()
  {
    return $this->tableConstraints;
  }
  
  public function setTableReference(TableReference $tableReference)
  {
    $this->tableReference = $tableReference;
  }
  
  public function getTableReference()
  {
    return $this->tableReference;
  }
  
  public function setTableReplicationInfo(TableReplicationInfo $tableReplicationInfo)
  {
    $this->tableReplicationInfo = $tableReplicationInfo;
  }
  
  public function getTableReplicationInfo()
  {
    return $this->tableReplicationInfo;
  }
  
  public function setTimePartitioning(TimePartitioning $timePartitioning)
  {
    $this->timePartitioning = $timePartitioning;
  }
  
  public function getTimePartitioning()
  {
    return $this->timePartitioning;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setView(ViewDefinition $view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(Table::class, 'Google_Service_Bigquery_Table');
