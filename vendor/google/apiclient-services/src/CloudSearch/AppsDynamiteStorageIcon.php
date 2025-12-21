<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageIcon extends \Google\Model
{
  
  public $altText;
  
  public $iconUrl;
  
  public $imageType;
  
  public $knownIcon;
  protected $materialIconType = AppsDynamiteStorageMaterialIcon::class;
  protected $materialIconDataType = '';

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setImageType($imageType)
  {
    $this->imageType = $imageType;
  }
  
  public function getImageType()
  {
    return $this->imageType;
  }
  
  public function setKnownIcon($knownIcon)
  {
    $this->knownIcon = $knownIcon;
  }
  
  public function getKnownIcon()
  {
    return $this->knownIcon;
  }
  
  public function setMaterialIcon(AppsDynamiteStorageMaterialIcon $materialIcon)
  {
    $this->materialIcon = $materialIcon;
  }
  
  public function getMaterialIcon()
  {
    return $this->materialIcon;
  }
}


class_alias(AppsDynamiteStorageIcon::class, 'Google_Service_CloudSearch_AppsDynamiteStorageIcon');
