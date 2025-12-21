<?php


namespace Google\Service\Slides;

class InsertTableRowsRequest extends \Google\Model
{
  protected $cellLocationType = TableCellLocation::class;
  protected $cellLocationDataType = '';
  
  public $insertBelow;
  
  public $number;
  
  public $tableObjectId;

  
  public function setCellLocation(TableCellLocation $cellLocation)
  {
    $this->cellLocation = $cellLocation;
  }
  
  public function getCellLocation()
  {
    return $this->cellLocation;
  }
  
  public function setInsertBelow($insertBelow)
  {
    $this->insertBelow = $insertBelow;
  }
  
  public function getInsertBelow()
  {
    return $this->insertBelow;
  }
  
  public function setNumber($number)
  {
    $this->number = $number;
  }
  
  public function getNumber()
  {
    return $this->number;
  }
  
  public function setTableObjectId($tableObjectId)
  {
    $this->tableObjectId = $tableObjectId;
  }
  
  public function getTableObjectId()
  {
    return $this->tableObjectId;
  }
}


class_alias(InsertTableRowsRequest::class, 'Google_Service_Slides_InsertTableRowsRequest');
