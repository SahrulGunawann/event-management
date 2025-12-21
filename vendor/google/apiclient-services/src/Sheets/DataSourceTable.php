<?php


namespace Google\Service\Sheets;

class DataSourceTable extends \Google\Collection
{
  
  public const COLUMN_SELECTION_TYPE_DATA_SOURCE_TABLE_COLUMN_SELECTION_TYPE_UNSPECIFIED = 'DATA_SOURCE_TABLE_COLUMN_SELECTION_TYPE_UNSPECIFIED';
  
  public const COLUMN_SELECTION_TYPE_SELECTED = 'SELECTED';
  
  public const COLUMN_SELECTION_TYPE_SYNC_ALL = 'SYNC_ALL';
  protected $collection_key = 'sortSpecs';
  
  public $columnSelectionType;
  protected $columnsType = DataSourceColumnReference::class;
  protected $columnsDataType = 'array';
  protected $dataExecutionStatusType = DataExecutionStatus::class;
  protected $dataExecutionStatusDataType = '';
  
  public $dataSourceId;
  protected $filterSpecsType = FilterSpec::class;
  protected $filterSpecsDataType = 'array';
  
  public $rowLimit;
  protected $sortSpecsType = SortSpec::class;
  protected $sortSpecsDataType = 'array';

  
  public function setColumnSelectionType($columnSelectionType)
  {
    $this->columnSelectionType = $columnSelectionType;
  }
  
  public function getColumnSelectionType()
  {
    return $this->columnSelectionType;
  }
  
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
  
  public function setFilterSpecs($filterSpecs)
  {
    $this->filterSpecs = $filterSpecs;
  }
  
  public function getFilterSpecs()
  {
    return $this->filterSpecs;
  }
  
  public function setRowLimit($rowLimit)
  {
    $this->rowLimit = $rowLimit;
  }
  
  public function getRowLimit()
  {
    return $this->rowLimit;
  }
  
  public function setSortSpecs($sortSpecs)
  {
    $this->sortSpecs = $sortSpecs;
  }
  
  public function getSortSpecs()
  {
    return $this->sortSpecs;
  }
}


class_alias(DataSourceTable::class, 'Google_Service_Sheets_DataSourceTable');
