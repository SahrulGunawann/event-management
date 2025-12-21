<?php


namespace Google\Service\CloudAsset;

class QueryResult extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $nextPageToken;
  
  public $rows;
  protected $schemaType = TableSchema::class;
  protected $schemaDataType = '';
  
  public $totalRows;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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
  
  public function setTotalRows($totalRows)
  {
    $this->totalRows = $totalRows;
  }
  
  public function getTotalRows()
  {
    return $this->totalRows;
  }
}


class_alias(QueryResult::class, 'Google_Service_CloudAsset_QueryResult');
