<?php


namespace Google\Service\Dataform;

class Relation extends \Google\Collection
{
  
  public const FILE_FORMAT_FILE_FORMAT_UNSPECIFIED = 'FILE_FORMAT_UNSPECIFIED';
  
  public const FILE_FORMAT_PARQUET = 'PARQUET';
  
  public const RELATION_TYPE_RELATION_TYPE_UNSPECIFIED = 'RELATION_TYPE_UNSPECIFIED';
  
  public const RELATION_TYPE_TABLE = 'TABLE';
  
  public const RELATION_TYPE_VIEW = 'VIEW';
  
  public const RELATION_TYPE_INCREMENTAL_TABLE = 'INCREMENTAL_TABLE';
  
  public const RELATION_TYPE_MATERIALIZED_VIEW = 'MATERIALIZED_VIEW';
  
  public const TABLE_FORMAT_TABLE_FORMAT_UNSPECIFIED = 'TABLE_FORMAT_UNSPECIFIED';
  
  public const TABLE_FORMAT_ICEBERG = 'ICEBERG';
  protected $collection_key = 'tags';
  
  public $additionalOptions;
  
  public $clusterExpressions;
  
  public $connection;
  protected $dependencyTargetsType = Target::class;
  protected $dependencyTargetsDataType = 'array';
  
  public $disabled;
  
  public $fileFormat;
  protected $incrementalTableConfigType = IncrementalTableConfig::class;
  protected $incrementalTableConfigDataType = '';
  
  public $partitionExpirationDays;
  
  public $partitionExpression;
  
  public $postOperations;
  
  public $preOperations;
  protected $relationDescriptorType = RelationDescriptor::class;
  protected $relationDescriptorDataType = '';
  
  public $relationType;
  
  public $requirePartitionFilter;
  
  public $selectQuery;
  
  public $storageUri;
  
  public $tableFormat;
  
  public $tags;

  
  public function setAdditionalOptions($additionalOptions)
  {
    $this->additionalOptions = $additionalOptions;
  }
  
  public function getAdditionalOptions()
  {
    return $this->additionalOptions;
  }
  
  public function setClusterExpressions($clusterExpressions)
  {
    $this->clusterExpressions = $clusterExpressions;
  }
  
  public function getClusterExpressions()
  {
    return $this->clusterExpressions;
  }
  
  public function setConnection($connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setDependencyTargets($dependencyTargets)
  {
    $this->dependencyTargets = $dependencyTargets;
  }
  
  public function getDependencyTargets()
  {
    return $this->dependencyTargets;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setFileFormat($fileFormat)
  {
    $this->fileFormat = $fileFormat;
  }
  
  public function getFileFormat()
  {
    return $this->fileFormat;
  }
  
  public function setIncrementalTableConfig(IncrementalTableConfig $incrementalTableConfig)
  {
    $this->incrementalTableConfig = $incrementalTableConfig;
  }
  
  public function getIncrementalTableConfig()
  {
    return $this->incrementalTableConfig;
  }
  
  public function setPartitionExpirationDays($partitionExpirationDays)
  {
    $this->partitionExpirationDays = $partitionExpirationDays;
  }
  
  public function getPartitionExpirationDays()
  {
    return $this->partitionExpirationDays;
  }
  
  public function setPartitionExpression($partitionExpression)
  {
    $this->partitionExpression = $partitionExpression;
  }
  
  public function getPartitionExpression()
  {
    return $this->partitionExpression;
  }
  
  public function setPostOperations($postOperations)
  {
    $this->postOperations = $postOperations;
  }
  
  public function getPostOperations()
  {
    return $this->postOperations;
  }
  
  public function setPreOperations($preOperations)
  {
    $this->preOperations = $preOperations;
  }
  
  public function getPreOperations()
  {
    return $this->preOperations;
  }
  
  public function setRelationDescriptor(RelationDescriptor $relationDescriptor)
  {
    $this->relationDescriptor = $relationDescriptor;
  }
  
  public function getRelationDescriptor()
  {
    return $this->relationDescriptor;
  }
  
  public function setRelationType($relationType)
  {
    $this->relationType = $relationType;
  }
  
  public function getRelationType()
  {
    return $this->relationType;
  }
  
  public function setRequirePartitionFilter($requirePartitionFilter)
  {
    $this->requirePartitionFilter = $requirePartitionFilter;
  }
  
  public function getRequirePartitionFilter()
  {
    return $this->requirePartitionFilter;
  }
  
  public function setSelectQuery($selectQuery)
  {
    $this->selectQuery = $selectQuery;
  }
  
  public function getSelectQuery()
  {
    return $this->selectQuery;
  }
  
  public function setStorageUri($storageUri)
  {
    $this->storageUri = $storageUri;
  }
  
  public function getStorageUri()
  {
    return $this->storageUri;
  }
  
  public function setTableFormat($tableFormat)
  {
    $this->tableFormat = $tableFormat;
  }
  
  public function getTableFormat()
  {
    return $this->tableFormat;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(Relation::class, 'Google_Service_Dataform_Relation');
