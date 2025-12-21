<?php


namespace Google\Service\CloudAlloyDBAdmin;

class CsvExportOptions extends \Google\Model
{
  
  public $escapeCharacter;
  
  public $fieldDelimiter;
  
  public $quoteCharacter;
  
  public $selectQuery;

  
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
  
  public function setSelectQuery($selectQuery)
  {
    $this->selectQuery = $selectQuery;
  }
  
  public function getSelectQuery()
  {
    return $this->selectQuery;
  }
}


class_alias(CsvExportOptions::class, 'Google_Service_CloudAlloyDBAdmin_CsvExportOptions');
