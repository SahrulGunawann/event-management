<?php


namespace Google\Service\Bigquery;

class TableDataInsertAllResponseInsertErrors extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = ErrorProto::class;
  protected $errorsDataType = 'array';
  
  public $index;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
}


class_alias(TableDataInsertAllResponseInsertErrors::class, 'Google_Service_Bigquery_TableDataInsertAllResponseInsertErrors');
