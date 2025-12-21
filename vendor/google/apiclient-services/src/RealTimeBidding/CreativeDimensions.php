<?php


namespace Google\Service\RealTimeBidding;

class CreativeDimensions extends \Google\Model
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


class_alias(CreativeDimensions::class, 'Google_Service_RealTimeBidding_CreativeDimensions');
