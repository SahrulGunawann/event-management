<?php


namespace Google\Service\Slides;

class PageElementProperties extends \Google\Model
{
  
  public $pageObjectId;
  protected $sizeType = Size::class;
  protected $sizeDataType = '';
  protected $transformType = AffineTransform::class;
  protected $transformDataType = '';

  
  public function setPageObjectId($pageObjectId)
  {
    $this->pageObjectId = $pageObjectId;
  }
  
  public function getPageObjectId()
  {
    return $this->pageObjectId;
  }
  
  public function setSize(Size $size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setTransform(AffineTransform $transform)
  {
    $this->transform = $transform;
  }
  
  public function getTransform()
  {
    return $this->transform;
  }
}


class_alias(PageElementProperties::class, 'Google_Service_Slides_PageElementProperties');
