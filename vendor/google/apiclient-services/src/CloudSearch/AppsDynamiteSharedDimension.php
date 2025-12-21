<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedDimension extends \Google\Model
{
  
  public $height;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(AppsDynamiteSharedDimension::class, 'Google_Service_CloudSearch_AppsDynamiteSharedDimension');
