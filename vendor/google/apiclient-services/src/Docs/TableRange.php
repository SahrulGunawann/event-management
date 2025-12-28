<?php


namespace Google\Service\Docs;

class TableRange extends \Google\Model
{
  
  public $columnSpan;
  
  public $rowSpan;
  protected $tableCellLocationType = TableCellLocation::class;
  protected $tableCellLocationDataType = '';

  
  public function setColumnSpan($columnSpan)
  {
    $this->columnSpan = $columnSpan;
  }
  
  public function getColumnSpan()
  {
    return $this->columnSpan;
  }
  
  public function setRowSpan($rowSpan)
  {
    $this->rowSpan = $rowSpan;
  }
  
  public function getRowSpan()
  {
    return $this->rowSpan;
  }
  
  public function setTableCellLocation(TableCellLocation $tableCellLocation)
  {
    $this->tableCellLocation = $tableCellLocation;
  }
  
  public function getTableCellLocation()
  {
    return $this->tableCellLocation;
  }
}


class_alias(TableRange::class, 'Google_Service_Docs_TableRange');
