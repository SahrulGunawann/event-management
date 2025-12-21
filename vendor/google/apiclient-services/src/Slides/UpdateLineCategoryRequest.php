<?php


namespace Google\Service\Slides;

class UpdateLineCategoryRequest extends \Google\Model
{
  
  public const LINE_CATEGORY_LINE_CATEGORY_UNSPECIFIED = 'LINE_CATEGORY_UNSPECIFIED';
  
  public const LINE_CATEGORY_STRAIGHT = 'STRAIGHT';
  
  public const LINE_CATEGORY_BENT = 'BENT';
  
  public const LINE_CATEGORY_CURVED = 'CURVED';
  
  public $lineCategory;
  
  public $objectId;

  
  public function setLineCategory($lineCategory)
  {
    $this->lineCategory = $lineCategory;
  }
  
  public function getLineCategory()
  {
    return $this->lineCategory;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
}


class_alias(UpdateLineCategoryRequest::class, 'Google_Service_Slides_UpdateLineCategoryRequest');
