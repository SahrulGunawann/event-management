<?php


namespace Google\Service\Slides;

class Size extends \Google\Model
{
  protected $heightType = Dimension::class;
  protected $heightDataType = '';
  protected $widthType = Dimension::class;
  protected $widthDataType = '';

  
  public function setHeight(Dimension $height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setWidth(Dimension $width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(Size::class, 'Google_Service_Slides_Size');
