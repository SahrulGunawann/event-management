<?php


namespace Google\Service\SQLAdmin;

class ImportContextCsvImportOptions extends \Google\Collection
{
  protected $collection_key = 'columns';
  
  public $columns;
  
  public $escapeCharacter;
  
  public $fieldsTerminatedBy;
  
  public $linesTerminatedBy;
  
  public $quoteCharacter;
  
  public $table;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setEscapeCharacter($escapeCharacter)
  {
    $this->escapeCharacter = $escapeCharacter;
  }
  
  public function getEscapeCharacter()
  {
    return $this->escapeCharacter;
  }
  
  public function setFieldsTerminatedBy($fieldsTerminatedBy)
  {
    $this->fieldsTerminatedBy = $fieldsTerminatedBy;
  }
  
  public function getFieldsTerminatedBy()
  {
    return $this->fieldsTerminatedBy;
  }
  
  public function setLinesTerminatedBy($linesTerminatedBy)
  {
    $this->linesTerminatedBy = $linesTerminatedBy;
  }
  
  public function getLinesTerminatedBy()
  {
    return $this->linesTerminatedBy;
  }
  
  public function setQuoteCharacter($quoteCharacter)
  {
    $this->quoteCharacter = $quoteCharacter;
  }
  
  public function getQuoteCharacter()
  {
    return $this->quoteCharacter;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(ImportContextCsvImportOptions::class, 'Google_Service_SQLAdmin_ImportContextCsvImportOptions');
