<?php


namespace Google\Service\Dfareporting;

class StudioCreativeDimension extends \Google\Model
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


class_alias(StudioCreativeDimension::class, 'Google_Service_Dfareporting_StudioCreativeDimension');
