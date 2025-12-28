<?php


namespace Google\Service\Slides;

class InsertTextRequest extends \Google\Model
{
  protected $cellLocationType = TableCellLocation::class;
  protected $cellLocationDataType = '';
  
  public $insertionIndex;
  
  public $objectId;
  
  public $text;

  
  public function setCellLocation(TableCellLocation $cellLocation)
  {
    $this->cellLocation = $cellLocation;
  }
  
  public function getCellLocation()
  {
    return $this->cellLocation;
  }
  
  public function setInsertionIndex($insertionIndex)
  {
    $this->insertionIndex = $insertionIndex;
  }
  
  public function getInsertionIndex()
  {
    return $this->insertionIndex;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(InsertTextRequest::class, 'Google_Service_Slides_InsertTextRequest');
