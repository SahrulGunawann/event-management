<?php


namespace Google\Service\Slides;

class UpdateImagePropertiesRequest extends \Google\Model
{
  
  public $fields;
  protected $imagePropertiesType = ImageProperties::class;
  protected $imagePropertiesDataType = '';
  
  public $objectId;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setImageProperties(ImageProperties $imageProperties)
  {
    $this->imageProperties = $imageProperties;
  }
  
  public function getImageProperties()
  {
    return $this->imageProperties;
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


class_alias(UpdateImagePropertiesRequest::class, 'Google_Service_Slides_UpdateImagePropertiesRequest');
