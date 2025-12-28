<?php


namespace Google\Service\Sheets;

class DataSourceSheetDimensionRange extends \Google\Collection
{
  protected $collection_key = 'columnReferences';
  protected $columnReferencesType = DataSourceColumnReference::class;
  protected $columnReferencesDataType = 'array';
  
  public $sheetId;

  
  public function setColumnReferences($columnReferences)
  {
    $this->columnReferences = $columnReferences;
  }
  
  public function getColumnReferences()
  {
    return $this->columnReferences;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
}


class_alias(DataSourceSheetDimensionRange::class, 'Google_Service_Sheets_DataSourceSheetDimensionRange');
