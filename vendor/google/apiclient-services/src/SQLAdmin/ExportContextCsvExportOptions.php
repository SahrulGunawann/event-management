<?php


namespace Google\Service\SQLAdmin;

class ExportContextCsvExportOptions extends \Google\Model
{
  
  public $escapeCharacter;
  
  public $fieldsTerminatedBy;
  
  public $linesTerminatedBy;
  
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
  
  public function setSelectQuery($selectQuery)
  {
    $this->selectQuery = $selectQuery;
  }
  
  public function getSelectQuery()
  {
    return $this->selectQuery;
  }
}


class_alias(ExportContextCsvExportOptions::class, 'Google_Service_SQLAdmin_ExportContextCsvExportOptions');
