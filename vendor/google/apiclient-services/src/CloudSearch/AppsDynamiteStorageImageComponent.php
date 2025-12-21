<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageImageComponent extends \Google\Model
{
  
  public $altText;
  protected $borderStyleType = AppsDynamiteStorageBorderStyle::class;
  protected $borderStyleDataType = '';
  protected $cropStyleType = AppsDynamiteStorageImageCropStyle::class;
  protected $cropStyleDataType = '';
  
  public $imageUri;

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setBorderStyle(AppsDynamiteStorageBorderStyle $borderStyle)
  {
    $this->borderStyle = $borderStyle;
  }
  
  public function getBorderStyle()
  {
    return $this->borderStyle;
  }
  
  public function setCropStyle(AppsDynamiteStorageImageCropStyle $cropStyle)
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


class_alias(AppsDynamiteStorageImageComponent::class, 'Google_Service_CloudSearch_AppsDynamiteStorageImageComponent');
