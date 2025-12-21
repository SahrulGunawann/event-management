<?php


namespace Google\Service\Slides;

class CreateImageRequest extends \Google\Model
{
  protected $elementPropertiesType = PageElementProperties::class;
  protected $elementPropertiesDataType = '';
  
  public $objectId;
  
  public $url;

  
  public function setElementProperties(PageElementProperties $elementProperties)
  {
    $this->elementProperties = $elementProperties;
  }
  
  public function getElementProperties()
  {
    return $this->elementProperties;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(CreateImageRequest::class, 'Google_Service_Slides_CreateImageRequest');
