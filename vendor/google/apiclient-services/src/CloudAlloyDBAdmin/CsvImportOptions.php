<?php


namespace Google\Service\CloudAlloyDBAdmin;

class CsvImportOptions extends \Google\Collection
{
  protected $collection_key = 'columns';
  
  public $columns;
  
  public $escapeCharacter;
  
  public $fieldDelimiter;
  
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
  
  public function setFieldDelimiter($fieldDelimiter)
  {
    $this->fieldDelimiter = $fieldDelimiter;
  }
  
  public function getFieldDelimiter()
  {
    return $this->fieldDelimiter;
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


class_alias(CsvImportOptions::class, 'Google_Service_CloudAlloyDBAdmin_CsvImportOptions');
