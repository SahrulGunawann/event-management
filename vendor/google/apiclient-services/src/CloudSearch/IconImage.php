<?php


namespace Google\Service\CloudSearch;

class IconImage extends \Google\Model
{
  
  public $altText;
  
  public $icon;
  
  public $iconUrl;
  
  public $imageStyle;

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setImageStyle($imageStyle)
  {
    $this->imageStyle = $imageStyle;
  }
  
  public function getImageStyle()
  {
    return $this->imageStyle;
  }
}


class_alias(IconImage::class, 'Google_Service_CloudSearch_IconImage');
