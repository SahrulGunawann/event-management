<?php


namespace Google\Service\Bigquery;

class JobConfigurationQuery extends \Google\Collection
{
  protected $collection_key = 'userDefinedFunctionResources';
  
  public $allowLargeResults;
  protected $clusteringType = Clustering::class;
  protected $clusteringDataType = '';
  protected $connectionPropertiesType = ConnectionProperty::class;
  protected $connectionPropertiesDataType = 'array';
  
  public $continuous;
  
  public $createDisposition;
  
  public $createSession;
  protected $defaultDatasetType = DatasetReference::class;
  protected $defaultDatasetDataType = '';
  protected $destinationEncryptionConfigurationType = EncryptionConfiguration::class;
  protected $destinationEncryptionConfigurationDataType = '';
  protected $destinationTableType = TableReference::class;
  protected $destinationTableDataType = '';
  
  public $flattenResults;
  
  public $maximumBillingTier;
  
  public $maximumBytesBilled;
  
  public $parameterMode;
  
  public $preserveNulls;
  
  public $priority;
  
  public $query;
  protected $queryParametersType = QueryParameter::class;
  protected $queryParametersDataType = 'array';
  protected $rangePartitioningType = RangePartitioning::class;
  protected $rangePartitioningDataType = '';
  
  public $schemaUpdateOptions;
  protected $scriptOptionsType = ScriptOptions::class;
  protected $scriptOptionsDataType = '';
  protected $systemVariablesType = SystemVariables::class;
  protected $systemVariablesDataType = '';
  protected $tableDefinitionsType = ExternalDataConfiguration::class;
  protected $tableDefinitionsDataType = 'map';
  protected $timePartitioningType = TimePartitioning::class;
  protected $timePartitioningDataType = '';
  
  public $useLegacySql;
  
  public $useQueryCache;
  protected $userDefinedFunctionResourcesType = UserDefinedFunctionResource::class;
  protected $userDefinedFunctionResourcesDataType = 'array';
  
  public $writeDisposition;
  
  public $writeIncrementalResults;

  
  public function setAllowLargeResults($allowLargeResults)
  {
    $this->allowLargeResults = $allowLargeResults;
  }
  
  public function getAllowLargeResults()
  {
    return $this->allowLargeResults;
  }
  
  public function setClustering(Clustering $clustering)
  {
    $this->clustering = $clustering;
  }
  
  public function getClustering()
  {
    return $this->clustering;
  }
  
  public function setConnectionProperties($connectionProperties)
  {
    $this->connectionProperties = $connectionProperties;
  }
  
  public function getConnectionProperties()
  {
    return $this->connectionProperties;
  }
  
  public function setContinuous($continuous)
  {
    $this->continuous = $continuous;
  }
  
  public function getContinuous()
  {
    return $this->continuous;
  }
  
  public function setCreateDisposition($createDisposition)
  {
    $this->createDisposition = $createDisposition;
  }
  
  public function getCreateDisposition()
  {
    return $this->createDisposition;
  }
  
  public function setCreateSession($createSession)
  {
    $this->createSession = $createSession;
  }
  
  public function getCreateSession()
  {
    return $this->createSession;
  }
  
  public function setDefaultDataset(DatasetReference $defaultDataset)
  {
    $this->defaultDataset = $defaultDataset;
  }
  
  public function getDefaultDataset()
  {
    return $this->defaultDataset;
  }
  
  public function setDestinationEncryptionConfiguration(EncryptionConfiguration $destinationEncryptionConfiguration)
  {
    $this->destinationEncryptionConfiguration = $destinationEncryptionConfiguration;
  }
  
  public function getDestinationEncryptionConfiguration()
  {
    return $this->destinationEncryptionConfiguration;
  }
  
  public function setDestinationTable(TableReference $destinationTable)
  {
    $this->destinationTable = $destinationTable;
  }
  
  public function getDestinationTable()
  {
    return $this->destinationTable;
  }
  
  public function setFlattenResults($flattenResults)
  {
    $this->flattenResults = $flattenResults;
  }
  
  public function getFlattenResults()
  {
    return $this->flattenResults;
  }
  
  public function setMaximumBillingTier($maximumBillingTier)
  {
    $this->maximumBillingTier = $maximumBillingTier;
  }
  
  public function getMaximumBillingTier()
  {
    return $this->maximumBillingTier;
  }
  
  public function setMaximumBytesBilled($maximumBytesBilled)
  {
    $this->maximumBytesBilled = $maximumBytesBilled;
  }
  
  public function getMaximumBytesBilled()
  {
    return $this->maximumBytesBilled;
  }
  
  public function setParameterMode($parameterMode)
  {
    $this->parameterMode = $parameterMode;
  }
  
  public function getParameterMode()
  {
    return $this->parameterMode;
  }
  
  public function setPreserveNulls($preserveNulls)
  {
    $this->preserveNulls = $preserveNulls;
  }
  
  public function getPreserveNulls()
  {
    return $this->preserveNulls;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryParameters($queryParameters)
  {
    $this->queryParameters = $queryParameters;
  }
  
  public function getQueryParameters()
  {
    return $this->queryParameters;
  }
  
  public function setRangePartitioning(RangePartitioning $rangePartitioning)
  {
    $this->rangePartitioning = $rangePartitioning;
  }
  
  public function getRangePartitioning()
  {
    return $this->rangePartitioning;
  }
  
  public function setSchemaUpdateOptions($schemaUpdateOptions)
  {
    $this->schemaUpdateOptions = $schemaUpdateOptions;
  }
  
  public function getSchemaUpdateOptions()
  {
    return $this->schemaUpdateOptions;
  }
  
  public function setScriptOptions(ScriptOptions $scriptOptions)
  {
    $this->scriptOptions = $scriptOptions;
  }
  
  public function getScriptOptions()
  {
    return $this->scriptOptions;
  }
  
  public function setSystemVariables(SystemVariables $systemVariables)
  {
    $this->systemVariables = $systemVariables;
  }
  
  public function getSystemVariables()
  {
    return $this->systemVariables;
  }
  
  public function setTableDefinitions($tableDefinitions)
  {
    $this->tableDefinitions = $tableDefinitions;
  }
  
  public function getTableDefinitions()
  {
    return $this->tableDefinitions;
  }
  
  public function setTimePartitioning(TimePartitioning $timePartitioning)
  {
    $this->timePartitioning = $timePartitioning;
  }
  
  public function getTimePartitioning()
  {
    return $this->timePartitioning;
  }
  
  public function setUseLegacySql($useLegacySql)
  {
    $this->useLegacySql = $useLegacySql;
  }
  
  public function getUseLegacySql()
  {
    return $this->useLegacySql;
  }
  
  public function setUseQueryCache($useQueryCache)
  {
    $this->useQueryCache = $useQueryCache;
  }
  
  public function getUseQueryCache()
  {
    return $this->useQueryCache;
  }
  
  public function setUserDefinedFunctionResources($userDefinedFunctionResources)
  {
    $this->userDefinedFunctionResources = $userDefinedFunctionResources;
  }
  
  public function getUserDefinedFunctionResources()
  {
    return $this->userDefinedFunctionResources;
  }
  
  public function setWriteDisposition($writeDisposition)
  {
    $this->writeDisposition = $writeDisposition;
  }
  
  public function getWriteDisposition()
  {
    return $this->writeDisposition;
  }
  
  public function setWriteIncrementalResults($writeIncrementalResults)
  {
    $this->writeIncrementalResults = $writeIncrementalResults;
  }
  
  public function getWriteIncrementalResults()
  {
    return $this->writeIncrementalResults;
  }
}


class_alias(JobConfigurationQuery::class, 'Google_Service_Bigquery_JobConfigurationQuery');
