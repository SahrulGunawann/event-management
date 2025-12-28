<?php


namespace Google\Service\Slides;

class UpdatePagePropertiesRequest extends \Google\Model
{
  
  public $fields;
  
  public $objectId;
  protected $pagePropertiesType = PageProperties::class;
  protected $pagePropertiesDataType = '';

  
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
  
  public function setPageProperties(PageProperties $pageProperties)
  {
    $this->pageProperties = $pageProperties;
  }
  
  public function getPageProperties()
  {
    return $this->pageProperties;
  }
}


class_alias(UpdatePagePropertiesRequest::class, 'Google_Service_Slides_UpdatePagePropertiesRequest');
