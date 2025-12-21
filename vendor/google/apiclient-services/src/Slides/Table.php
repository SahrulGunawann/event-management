<?php


namespace Google\Service\Slides;

class Table extends \Google\Collection
{
  protected $collection_key = 'verticalBorderRows';
  
  public $columns;
  protected $horizontalBorderRowsType = TableBorderRow::class;
  protected $horizontalBorderRowsDataType = 'array';
  
  public $rows;
  protected $tableColumnsType = TableColumnProperties::class;
  protected $tableColumnsDataType = 'array';
  protected $tableRowsType = TableRow::class;
  protected $tableRowsDataType = 'array';
  protected $verticalBorderRowsType = TableBorderRow::class;
  protected $verticalBorderRowsDataType = 'array';

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setHorizontalBorderRows($horizontalBorderRows)
  {
    $this->horizontalBorderRows = $horizontalBorderRows;
  }
  
  public function getHorizontalBorderRows()
  {
    return $this->horizontalBorderRows;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setTableColumns($tableColumns)
  {
    $this->tableColumns = $tableColumns;
  }
  
  public function getTableColumns()
  {
    return $this->tableColumns;
  }
  
  public function setTableRows($tableRows)
  {
    $this->tableRows = $tableRows;
  }
  
  public function getTableRows()
  {
    return $this->tableRows;
  }
  
  public function setVerticalBorderRows($verticalBorderRows)
  {
    $this->verticalBorderRows = $verticalBorderRows;
  }
  
  public function getVerticalBorderRows()
  {
    return $this->verticalBorderRows;
  }
}


class_alias(Table::class, 'Google_Service_Slides_Table');
