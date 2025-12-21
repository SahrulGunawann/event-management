<?php


namespace Google\Service\Slides;

class Image extends \Google\Model
{
  
  public $contentUrl;
  protected $imagePropertiesType = ImageProperties::class;
  protected $imagePropertiesDataType = '';
  protected $placeholderType = Placeholder::class;
  protected $placeholderDataType = '';
  
  public $sourceUrl;

  
  public function setContentUrl($contentUrl)
  {
    $this->contentUrl = $contentUrl;
  }
  
  public function getContentUrl()
  {
    return $this->contentUrl;
  }
  
  public function setImageProperties(ImageProperties $imageProperties)
  {
    $this->imageProperties = $imageProperties;
  }
  
  public function getImageProperties()
  {
    return $this->imageProperties;
  }
  
  public function setPlaceholder(Placeholder $placeholder)
  {
    $this->placeholder = $placeholder;
  }
  
  public function getPlaceholder()
  {
    return $this->placeholder;
  }
  
  public function setSourceUrl($sourceUrl)
  {
    $this->sourceUrl = $sourceUrl;
  }
  
  public function getSourceUrl()
  {
    return $this->sourceUrl;
  }
}


class_alias(Image::class, 'Google_Service_Slides_Image');
