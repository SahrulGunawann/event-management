<?php


namespace Google\Service\Bigquery;

class TableDataInsertAllResponse extends \Google\Collection
{
  protected $collection_key = 'insertErrors';
  protected $insertErrorsType = TableDataInsertAllResponseInsertErrors::class;
  protected $insertErrorsDataType = 'array';
  
  public $kind;

  
  public function setInsertErrors($insertErrors)
  {
    $this->insertErrors = $insertErrors;
  }
  
  public function getInsertErrors()
  {
    return $this->insertErrors;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(TableDataInsertAllResponse::class, 'Google_Service_Bigquery_TableDataInsertAllResponse');
