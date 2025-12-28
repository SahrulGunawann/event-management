<?php


namespace Google\Service\Sheets;

class GridCoordinate extends \Google\Model
{
  
  public $columnIndex;
  
  public $rowIndex;
  
  public $sheetId;

  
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
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
}


class_alias(GridCoordinate::class, 'Google_Service_Sheets_GridCoordinate');
