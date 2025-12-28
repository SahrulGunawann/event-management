<?php


namespace Google\Service\Slides;

class UpdateVideoPropertiesRequest extends \Google\Model
{
  
  public $fields;
  
  public $objectId;
  protected $videoPropertiesType = VideoProperties::class;
  protected $videoPropertiesDataType = '';

  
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
  
  public function setVideoProperties(VideoProperties $videoProperties)
  {
    $this->videoProperties = $videoProperties;
  }
  
  public function getVideoProperties()
  {
    return $this->videoProperties;
  }
}


class_alias(UpdateVideoPropertiesRequest::class, 'Google_Service_Slides_UpdateVideoPropertiesRequest');
