<?php


namespace Google\Service\Slides;

class TableCellLocation extends \Google\Model
{
  
  public $columnIndex;
  
  public $rowIndex;

  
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
}


class_alias(TableCellLocation::class, 'Google_Service_Slides_TableCellLocation');
