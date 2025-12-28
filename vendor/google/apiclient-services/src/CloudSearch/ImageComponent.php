<?php


namespace Google\Service\CloudSearch;

class ImageComponent extends \Google\Model
{
  
  public $altText;
  protected $borderStyleType = BorderStyle::class;
  protected $borderStyleDataType = '';
  protected $cropStyleType = ImageCropStyle::class;
  protected $cropStyleDataType = '';
  
  public $imageUrl;

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setBorderStyle(BorderStyle $borderStyle)
  {
    $this->borderStyle = $borderStyle;
  }
  
  public function getBorderStyle()
  {
    return $this->borderStyle;
  }
  
  public function setCropStyle(ImageCropStyle $cropStyle)
  {
    $this->cropStyle = $cropStyle;
  }
  
  public function getCropStyle()
  {
    return $this->cropStyle;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
}


class_alias(ImageComponent::class, 'Google_Service_CloudSearch_ImageComponent');
