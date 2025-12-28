<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTableSpec extends \Google\Model
{
  protected $columnSpecsType = XPSColumnSpec::class;
  protected $columnSpecsDataType = 'map';
  
  public $importedDataSizeInBytes;
  
  public $rowCount;
  
  public $timeColumnId;
  
  public $validRowCount;

  
  public function setColumnSpecs($columnSpecs)
  {
    $this->columnSpecs = $columnSpecs;
  }
  
  public function getColumnSpecs()
  {
    return $this->columnSpecs;
  }
  
  public function setImportedDataSizeInBytes($importedDataSizeInBytes)
  {
    $this->importedDataSizeInBytes = $importedDataSizeInBytes;
  }
  
  public function getImportedDataSizeInBytes()
  {
    return $this->importedDataSizeInBytes;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setTimeColumnId($timeColumnId)
  {
    $this->timeColumnId = $timeColumnId;
  }
  
  public function getTimeColumnId()
  {
    return $this->timeColumnId;
  }
  
  public function setValidRowCount($validRowCount)
  {
    $this->validRowCount = $validRowCount;
  }
  
  public function getValidRowCount()
  {
    return $this->validRowCount;
  }
}


class_alias(XPSTableSpec::class, 'Google_Service_CloudNaturalLanguage_XPSTableSpec');
