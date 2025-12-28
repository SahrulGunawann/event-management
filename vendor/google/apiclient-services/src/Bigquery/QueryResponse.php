<?php


namespace Google\Service\Bigquery;

class QueryResponse extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $cacheHit;
  
  public $creationTime;
  protected $dmlStatsType = DmlStatistics::class;
  protected $dmlStatsDataType = '';
  
  public $endTime;
  protected $errorsType = ErrorProto::class;
  protected $errorsDataType = 'array';
  
  public $jobComplete;
  protected $jobCreationReasonType = JobCreationReason::class;
  protected $jobCreationReasonDataType = '';
  protected $jobReferenceType = JobReference::class;
  protected $jobReferenceDataType = '';
  
  public $kind;
  
  public $location;
  
  public $numDmlAffectedRows;
  
  public $pageToken;
  
  public $queryId;
  protected $rowsType = TableRow::class;
  protected $rowsDataType = 'array';
  protected $schemaType = TableSchema::class;
  protected $schemaDataType = '';
  protected $sessionInfoType = SessionInfo::class;
  protected $sessionInfoDataType = '';
  
  public $startTime;
  
  public $totalBytesBilled;
  
  public $totalBytesProcessed;
  
  public $totalRows;
  
  public $totalSlotMs;

  
  public function setCacheHit($cacheHit)
  {
    $this->cacheHit = $cacheHit;
  }
  
  public function getCacheHit()
  {
    return $this->cacheHit;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDmlStats(DmlStatistics $dmlStats)
  {
    $this->dmlStats = $dmlStats;
  }
  
  public function getDmlStats()
  {
    return $this->dmlStats;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setJobComplete($jobComplete)
  {
    $this->jobComplete = $jobComplete;
  }
  
  public function getJobComplete()
  {
    return $this->jobComplete;
  }
  
  public function setJobCreationReason(JobCreationReason $jobCreationReason)
  {
    $this->jobCreationReason = $jobCreationReason;
  }
  
  public function getJobCreationReason()
  {
    return $this->jobCreationReason;
  }
  
  public function setJobReference(JobReference $jobReference)
  {
    $this->jobReference = $jobReference;
  }
  
  public function getJobReference()
  {
    return $this->jobReference;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setNumDmlAffectedRows($numDmlAffectedRows)
  {
    $this->numDmlAffectedRows = $numDmlAffectedRows;
  }
  
  public function getNumDmlAffectedRows()
  {
    return $this->numDmlAffectedRows;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setQueryId($queryId)
  {
    $this->queryId = $queryId;
  }
  
  public function getQueryId()
  {
    return $this->queryId;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setSchema(TableSchema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSessionInfo(SessionInfo $sessionInfo)
  {
    $this->sessionInfo = $sessionInfo;
  }
  
  public function getSessionInfo()
  {
    return $this->sessionInfo;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTotalBytesBilled($totalBytesBilled)
  {
    $this->totalBytesBilled = $totalBytesBilled;
  }
  
  public function getTotalBytesBilled()
  {
    return $this->totalBytesBilled;
  }
  
  public function setTotalBytesProcessed($totalBytesProcessed)
  {
    $this->totalBytesProcessed = $totalBytesProcessed;
  }
  
  public function getTotalBytesProcessed()
  {
    return $this->totalBytesProcessed;
  }
  
  public function setTotalRows($totalRows)
  {
    $this->totalRows = $totalRows;
  }
  
  public function getTotalRows()
  {
    return $this->totalRows;
  }
  
  public function setTotalSlotMs($totalSlotMs)
  {
    $this->totalSlotMs = $totalSlotMs;
  }
  
  public function getTotalSlotMs()
  {
    return $this->totalSlotMs;
  }
}


class_alias(QueryResponse::class, 'Google_Service_Bigquery_QueryResponse');
