<?php


namespace Google\Service\Docs;

class TableCellLocation extends \Google\Model
{
  
  public $columnIndex;
  
  public $rowIndex;
  protected $tableStartLocationType = Location::class;
  protected $tableStartLocationDataType = '';

  
  public function setColumnIndex($columnIndex)
  {
    $this->columnIndex = $columnIndex;
  }
  
  public function getColumnIndex()
  {
    return $this->columnIndex;
  }
  
  public function setRowIndex($rowIndex)
  {
    $this->rowIndex = $rowIndex;
  }
  
  public function getRowIndex()
  {
    return $this->rowIndex;
  }
  
  public function setTableStartLocation(Location $tableStartLocation)
  {
    $this->tableStartLocation = $tableStartLocation;
  }
  
  public function getTableStartLocation()
  {
    return $this->tableStartLocation;
  }
}


class_alias(TableCellLocation::class, 'Google_Service_Docs_TableCellLocation');
