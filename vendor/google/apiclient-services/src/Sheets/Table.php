<?php


namespace Google\Service\Sheets;

class Table extends \Google\Collection
{
  protected $collection_key = 'columnProperties';
  protected $columnPropertiesType = TableColumnProperties::class;
  protected $columnPropertiesDataType = 'array';
  
  public $name;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $rowsPropertiesType = TableRowsProperties::class;
  protected $rowsPropertiesDataType = '';
  
  public $tableId;

  
  public function setColumnProperties($columnProperties)
  {
    $this->columnProperties = $columnProperties;
  }
  
  public function getColumnProperties()
  {
    return $this->columnProperties;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setRowsProperties(TableRowsProperties $rowsProperties)
  {
    $this->rowsProperties = $rowsProperties;
  }
  
  public function getRowsProperties()
  {
    return $this->rowsProperties;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(Table::class, 'Google_Service_Sheets_Table');
