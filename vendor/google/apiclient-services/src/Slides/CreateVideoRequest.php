<?php


namespace Google\Service\Slides;

class CreateVideoRequest extends \Google\Model
{
  
  public const SOURCE_SOURCE_UNSPECIFIED = 'SOURCE_UNSPECIFIED';
  
  public const SOURCE_YOUTUBE = 'YOUTUBE';
  
  public const SOURCE_DRIVE = 'DRIVE';
  protected $elementPropertiesType = PageElementProperties::class;
  protected $elementPropertiesDataType = '';
  
  public $id;
  
  public $objectId;
  
  public $source;

  
  public function setElementProperties(PageElementProperties $elementProperties)
  {
    $this->elementProperties = $elementProperties;
  }
  
  public function getElementProperties()
  {
    return $this->elementProperties;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(CreateVideoRequest::class, 'Google_Service_Slides_CreateVideoRequest');
