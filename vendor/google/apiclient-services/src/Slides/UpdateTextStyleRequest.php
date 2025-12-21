<?php


namespace Google\Service\Slides;

class UpdateTextStyleRequest extends \Google\Model
{
  protected $cellLocationType = TableCellLocation::class;
  protected $cellLocationDataType = '';
  
  public $fields;
  
  public $objectId;
  protected $styleType = TextStyle::class;
  protected $styleDataType = '';
  protected $textRangeType = Range::class;
  protected $textRangeDataType = '';

  
  public function setCellLocation(TableCellLocation $cellLocation)
  {
    $this->cellLocation = $cellLocation;
  }
  
  public function getCellLocation()
  {
    return $this->cellLocation;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setStyle(TextStyle $style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
  
  public function setTextRange(Range $textRange)
  {
    $this->textRange = $textRange;
  }
  
  public function getTextRange()
  {
    return $this->textRange;
  }
}


class_alias(UpdateTextStyleRequest::class, 'Google_Service_Slides_UpdateTextStyleRequest');
