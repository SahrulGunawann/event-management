<?php


namespace Google\Service\Sheets;

class DataSourceSheetProperties extends \Google\Collection
{
  protected $collection_key = 'columns';
  protected $columnsType = DataSourceColumn::class;
  protected $columnsDataType = 'array';
  protected $dataExecutionStatusType = DataExecutionStatus::class;
  protected $dataExecutionStatusDataType = '';
  
  public $dataSourceId;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setDataExecutionStatus(DataExecutionStatus $dataExecutionStatus)
  {
    $this->dataExecutionStatus = $dataExecutionStatus;
  }
  
  public function getDataExecutionStatus()
  {
    return $this->dataExecutionStatus;
  }
  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
}


class_alias(DataSourceSheetProperties::class, 'Google_Service_Sheets_DataSourceSheetProperties');
