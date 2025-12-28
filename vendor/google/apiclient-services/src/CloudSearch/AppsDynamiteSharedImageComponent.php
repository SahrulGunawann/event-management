<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedImageComponent extends \Google\Model
{
  
  public $altText;
  protected $borderStyleType = AppsDynamiteSharedBorderStyle::class;
  protected $borderStyleDataType = '';
  public $borderStyle;
  protected $cropStyleType = AppsDynamiteSharedImageCropStyle::class;
  protected $cropStyleDataType = '';
  public $cropStyle;
  
  public $imageUri;

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setBorderStyle(AppsDynamiteSharedBorderStyle $borderStyle)
  {
    $this->borderStyle = $borderStyle;
  }
  
  public function getBorderStyle()
  {
    return $this->borderStyle;
  }
  
  public function setCropStyle(AppsDynamiteSharedImageCropStyle $cropStyle)
  {
    $this->cropStyle = $cropStyle;
  }
  
  public function getCropStyle()
  {
    return $this->cropStyle;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
}


class_alias(AppsDynamiteSharedImageComponent::class, 'Google_Service_CloudSearch_AppsDynamiteSharedImageComponent');
