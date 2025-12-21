<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonImageDimension extends \Google\Model
{
  
  public $heightPixels;
  
  public $url;
  
  public $widthPixels;

  
  public function setHeightPixels($heightPixels)
  {
    $this->heightPixels = $heightPixels;
  }
  
  public function getHeightPixels()
  {
    return $this->heightPixels;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setWidthPixels($widthPixels)
  {
    $this->widthPixels = $widthPixels;
  }
  
  public function getWidthPixels()
  {
    return $this->widthPixels;
  }
}


class_alias(GoogleAdsSearchads360V0CommonImageDimension::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonImageDimension');
