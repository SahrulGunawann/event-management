<?php


namespace Google\Service\Sheets;

class DataSource extends \Google\Collection
{
  protected $collection_key = 'calculatedColumns';
  protected $calculatedColumnsType = DataSourceColumn::class;
  protected $calculatedColumnsDataType = 'array';
  
  public $dataSourceId;
  
  public $sheetId;
  protected $specType = DataSourceSpec::class;
  protected $specDataType = '';

  
  public function setCalculatedColumns($calculatedColumns)
  {
    $this->calculatedColumns = $calculatedColumns;
  }
  
  public function getCalculatedColumns()
  {
    return $this->calculatedColumns;
  }
  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
  
  public function setSpec(DataSourceSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(DataSource::class, 'Google_Service_Sheets_DataSource');
