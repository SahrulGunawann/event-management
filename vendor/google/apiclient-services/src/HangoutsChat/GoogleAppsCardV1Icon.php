<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Icon extends \Google\Model
{
  
  public const IMAGE_TYPE_SQUARE = 'SQUARE';
  
  public const IMAGE_TYPE_CIRCLE = 'CIRCLE';
  
  public $altText;
  
  public $iconUrl;
  
  public $imageType;
  
  public $knownIcon;
  protected $materialIconType = GoogleAppsCardV1MaterialIcon::class;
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
  
  public function setMaterialIcon(GoogleAppsCardV1MaterialIcon $materialIcon)
  {
    $this->materialIcon = $materialIcon;
  }
  
  public function getMaterialIcon()
  {
    return $this->materialIcon;
  }
}


class_alias(GoogleAppsCardV1Icon::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Icon');
