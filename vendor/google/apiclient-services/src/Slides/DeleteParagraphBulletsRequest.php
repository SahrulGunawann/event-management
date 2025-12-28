<?php


namespace Google\Service\Slides;

class DeleteParagraphBulletsRequest extends \Google\Model
{
  protected $cellLocationType = TableCellLocation::class;
  protected $cellLocationDataType = '';
  
  public $objectId;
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
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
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


class_alias(DeleteParagraphBulletsRequest::class, 'Google_Service_Slides_DeleteParagraphBulletsRequest');
