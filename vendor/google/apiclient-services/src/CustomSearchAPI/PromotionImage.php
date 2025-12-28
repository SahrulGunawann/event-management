<?php


namespace Google\Service\CustomSearchAPI;

class PromotionImage extends \Google\Model
{
  
  public $height;
  
  public $source;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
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


class_alias(PromotionImage::class, 'Google_Service_CustomSearchAPI_PromotionImage');
