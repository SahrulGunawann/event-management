<?php


namespace Google\Service\Slides;

class CreateLineRequest extends \Google\Model
{
  
  public const CATEGORY_LINE_CATEGORY_UNSPECIFIED = 'LINE_CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_STRAIGHT = 'STRAIGHT';
  
  public const CATEGORY_BENT = 'BENT';
  
  public const CATEGORY_CURVED = 'CURVED';
  
  public const LINE_CATEGORY_STRAIGHT = 'STRAIGHT';
  
  public const LINE_CATEGORY_BENT = 'BENT';
  
  public const LINE_CATEGORY_CURVED = 'CURVED';
  
  public $category;
  protected $elementPropertiesType = PageElementProperties::class;
  protected $elementPropertiesDataType = '';
  
  public $lineCategory;
  
  public $objectId;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setElementProperties(PageElementProperties $elementProperties)
  {
    $this->elementProperties = $elementProperties;
  }
  
  public function getElementProperties()
  {
    return $this->elementProperties;
  }
  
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


class_alias(CreateLineRequest::class, 'Google_Service_Slides_CreateLineRequest');
