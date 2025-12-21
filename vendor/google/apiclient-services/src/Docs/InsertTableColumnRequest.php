<?php


namespace Google\Service\Docs;

class InsertTableColumnRequest extends \Google\Model
{
  
  public $insertRight;
  protected $tableCellLocationType = TableCellLocation::class;
  protected $tableCellLocationDataType = '';

  
  public function setInsertRight($insertRight)
  {
    $this->insertRight = $insertRight;
  }
  
  public function getInsertRight()
  {
    return $this->insertRight;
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


class_alias(InsertTableColumnRequest::class, 'Google_Service_Docs_InsertTableColumnRequest');
