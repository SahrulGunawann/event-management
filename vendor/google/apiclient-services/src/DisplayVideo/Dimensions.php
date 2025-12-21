<?php


namespace Google\Service\DisplayVideo;

class Dimensions extends \Google\Model
{
  
  public $heightPixels;
  
  public $widthPixels;

  
  public function setHeightPixels($heightPixels)
  {
    $this->heightPixels = $heightPixels;
  }
  
  public function getHeightPixels()
  {
    return $this->heightPixels;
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


class_alias(Dimensions::class, 'Google_Service_DisplayVideo_Dimensions');
