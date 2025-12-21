<?php


namespace Google\Service\Slides;

class UpdateLinePropertiesRequest extends \Google\Model
{
  
  public $fields;
  protected $linePropertiesType = LineProperties::class;
  protected $linePropertiesDataType = '';
  
  public $objectId;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setLineProperties(LineProperties $lineProperties)
  {
    $this->lineProperties = $lineProperties;
  }
  
  public function getLineProperties()
  {
    return $this->lineProperties;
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


class_alias(UpdateLinePropertiesRequest::class, 'Google_Service_Slides_UpdateLinePropertiesRequest');
