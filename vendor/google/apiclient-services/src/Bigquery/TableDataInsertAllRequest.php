<?php


namespace Google\Service\Bigquery;

class TableDataInsertAllRequest extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $ignoreUnknownValues;
  
  public $kind;
  protected $rowsType = TableDataInsertAllRequestRows::class;
  protected $rowsDataType = 'array';
  
  public $skipInvalidRows;
  
  public $templateSuffix;
  
  public $traceId;

  
  public function setIgnoreUnknownValues($ignoreUnknownValues)
  {
    $this->ignoreUnknownValues = $ignoreUnknownValues;
  }
  
  public function getIgnoreUnknownValues()
  {
    return $this->ignoreUnknownValues;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setSkipInvalidRows($skipInvalidRows)
  {
    $this->skipInvalidRows = $skipInvalidRows;
  }
  
  public function getSkipInvalidRows()
  {
    return $this->skipInvalidRows;
  }
  
  public function setTemplateSuffix($templateSuffix)
  {
    $this->templateSuffix = $templateSuffix;
  }
  
  public function getTemplateSuffix()
  {
    return $this->templateSuffix;
  }
  
  public function setTraceId($traceId)
  {
    $this->traceId = $traceId;
  }
  
  public function getTraceId()
  {
    return $this->traceId;
  }
}


class_alias(TableDataInsertAllRequest::class, 'Google_Service_Bigquery_TableDataInsertAllRequest');
