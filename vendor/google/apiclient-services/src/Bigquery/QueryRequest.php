<?php


namespace Google\Service\Bigquery;

class QueryRequest extends \Google\Collection
{
  
  public const JOB_CREATION_MODE_JOB_CREATION_MODE_UNSPECIFIED = 'JOB_CREATION_MODE_UNSPECIFIED';
  
  public const JOB_CREATION_MODE_JOB_CREATION_REQUIRED = 'JOB_CREATION_REQUIRED';
  
  public const JOB_CREATION_MODE_JOB_CREATION_OPTIONAL = 'JOB_CREATION_OPTIONAL';
  protected $collection_key = 'queryParameters';
  protected $connectionPropertiesType = ConnectionProperty::class;
  protected $connectionPropertiesDataType = 'array';
  
  public $continuous;
  
  public $createSession;
  protected $defaultDatasetType = DatasetReference::class;
  protected $defaultDatasetDataType = '';
  protected $destinationEncryptionConfigurationType = EncryptionConfiguration::class;
  protected $destinationEncryptionConfigurationDataType = '';
  
  public $dryRun;
  protected $formatOptionsType = DataFormatOptions::class;
  protected $formatOptionsDataType = '';
  
  public $jobCreationMode;
  
  public $jobTimeoutMs;
  
  public $kind;
  
  public $labels;
  
  public $location;
  
  public $maxResults;
  
  public $maxSlots;
  
  public $maximumBytesBilled;
  
  public $parameterMode;
  
  public $preserveNulls;
  
  public $query;
  protected $queryParametersType = QueryParameter::class;
  protected $queryParametersDataType = 'array';
  
  public $requestId;
  
  public $reservation;
  
  public $timeoutMs;
  
  public $useLegacySql;
  
  public $useQueryCache;
  
  public $writeIncrementalResults;

  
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
  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setFormatOptions(DataFormatOptions $formatOptions)
  {
    $this->formatOptions = $formatOptions;
  }
  
  public function getFormatOptions()
  {
    return $this->formatOptions;
  }
  
  public function setJobCreationMode($jobCreationMode)
  {
    $this->jobCreationMode = $jobCreationMode;
  }
  
  public function getJobCreationMode()
  {
    return $this->jobCreationMode;
  }
  
  public function setJobTimeoutMs($jobTimeoutMs)
  {
    $this->jobTimeoutMs = $jobTimeoutMs;
  }
  
  public function getJobTimeoutMs()
  {
    return $this->jobTimeoutMs;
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
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMaxResults($maxResults)
  {
    $this->maxResults = $maxResults;
  }
  
  public function getMaxResults()
  {
    return $this->maxResults;
  }
  
  public function setMaxSlots($maxSlots)
  {
    $this->maxSlots = $maxSlots;
  }
  
  public function getMaxSlots()
  {
    return $this->maxSlots;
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
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setReservation($reservation)
  {
    $this->reservation = $reservation;
  }
  
  public function getReservation()
  {
    return $this->reservation;
  }
  
  public function setTimeoutMs($timeoutMs)
  {
    $this->timeoutMs = $timeoutMs;
  }
  
  public function getTimeoutMs()
  {
    return $this->timeoutMs;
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
  
  public function setWriteIncrementalResults($writeIncrementalResults)
  {
    $this->writeIncrementalResults = $writeIncrementalResults;
  }
  
  public function getWriteIncrementalResults()
  {
    return $this->writeIncrementalResults;
  }
}


class_alias(QueryRequest::class, 'Google_Service_Bigquery_QueryRequest');
