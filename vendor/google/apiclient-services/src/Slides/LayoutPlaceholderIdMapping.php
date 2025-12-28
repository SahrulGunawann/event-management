<?php


namespace Google\Service\Slides;

class LayoutPlaceholderIdMapping extends \Google\Model
{
  protected $layoutPlaceholderType = Placeholder::class;
  protected $layoutPlaceholderDataType = '';
  
  public $layoutPlaceholderObjectId;
  
  public $objectId;

  
  public function setLayoutPlaceholder(Placeholder $layoutPlaceholder)
  {
    $this->layoutPlaceholder = $layoutPlaceholder;
  }
  
  public function getLayoutPlaceholder()
  {
    return $this->layoutPlaceholder;
  }
  
  public function setLayoutPlaceholderObjectId($layoutPlaceholderObjectId)
  {
    $this->layoutPlaceholderObjectId = $layoutPlaceholderObjectId;
  }
  
  public function getLayoutPlaceholderObjectId()
  {
    return $this->layoutPlaceholderObjectId;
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


class_alias(LayoutPlaceholderIdMapping::class, 'Google_Service_Slides_LayoutPlaceholderIdMapping');
