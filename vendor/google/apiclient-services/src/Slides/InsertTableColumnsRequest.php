<?php


namespace Google\Service\Slides;

class InsertTableColumnsRequest extends \Google\Model
{
  protected $cellLocationType = TableCellLocation::class;
  protected $cellLocationDataType = '';
  
  public $insertRight;
  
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
  
  public function setInsertRight($insertRight)
  {
    $this->insertRight = $insertRight;
  }
  
  public function getInsertRight()
  {
    return $this->insertRight;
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


class_alias(InsertTableColumnsRequest::class, 'Google_Service_Slides_InsertTableColumnsRequest');
