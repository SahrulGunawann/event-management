<?php


namespace Google\Service\Docs;

class InsertTableRowRequest extends \Google\Model
{
  
  public $insertBelow;
  protected $tableCellLocationType = TableCellLocation::class;
  protected $tableCellLocationDataType = '';

  
  public function setInsertBelow($insertBelow)
  {
    $this->insertBelow = $insertBelow;
  }
  
  public function getInsertBelow()
  {
    return $this->insertBelow;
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


class_alias(InsertTableRowRequest::class, 'Google_Service_Docs_InsertTableRowRequest');
