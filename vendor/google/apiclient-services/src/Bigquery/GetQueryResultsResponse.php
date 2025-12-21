<?php


namespace Google\Service\Bigquery;

class GetQueryResultsResponse extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $cacheHit;
  protected $errorsType = ErrorProto::class;
  protected $errorsDataType = 'array';
  
  public $etag;
  
  public $jobComplete;
  protected $jobReferenceType = JobReference::class;
  protected $jobReferenceDataType = '';
  
  public $kind;
  
  public $numDmlAffectedRows;
  
  public $pageToken;
  protected $rowsType = TableRow::class;
  protected $rowsDataType = 'array';
  protected $schemaType = TableSchema::class;
  protected $schemaDataType = '';
  
  public $totalBytesProcessed;
  
  public $totalRows;

  
  public function setCacheHit($cacheHit)
  {
    $this->cacheHit = $cacheHit;
  }
  
  public function getCacheHit()
  {
    return $this->cacheHit;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setJobComplete($jobComplete)
  {
    $this->jobComplete = $jobComplete;
  }
  
  public function getJobComplete()
  {
    return $this->jobComplete;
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
}


class_alias(GetQueryResultsResponse::class, 'Google_Service_Bigquery_GetQueryResultsResponse');
