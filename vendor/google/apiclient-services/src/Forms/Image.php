<?php


namespace Google\Service\Forms;

class Image extends \Google\Model
{
  
  public $altText;
  
  public $contentUri;
  protected $propertiesType = MediaProperties::class;
  protected $propertiesDataType = '';
  
  public $sourceUri;

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setContentUri($contentUri)
  {
    $this->contentUri = $contentUri;
  }
  
  public function getContentUri()
  {
    return $this->contentUri;
  }
  
  public function setProperties(MediaProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setSourceUri($sourceUri)
  {
    $this->sourceUri = $sourceUri;
  }
  
  public function getSourceUri()
  {
    return $this->sourceUri;
  }
}


class_alias(Image::class, 'Google_Service_Forms_Image');
