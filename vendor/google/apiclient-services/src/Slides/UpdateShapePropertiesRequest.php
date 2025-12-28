<?php


namespace Google\Service\Slides;

class UpdateShapePropertiesRequest extends \Google\Model
{
  
  public $fields;
  
  public $objectId;
  protected $shapePropertiesType = ShapeProperties::class;
  protected $shapePropertiesDataType = '';

  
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
  
  public function setShapeProperties(ShapeProperties $shapeProperties)
  {
    $this->shapeProperties = $shapeProperties;
  }
  
  public function getShapeProperties()
  {
    return $this->shapeProperties;
  }
}


class_alias(UpdateShapePropertiesRequest::class, 'Google_Service_Slides_UpdateShapePropertiesRequest');
