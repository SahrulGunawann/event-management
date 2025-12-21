<?php


namespace Google\Service\Slides;

class Thumbnail extends \Google\Model
{
  
  public $contentUrl;
  
  public $height;
  
  public $width;

  
  public function setContentUrl($contentUrl)
  {
    $this->contentUrl = $contentUrl;
  }
  
  public function getContentUrl()
  {
    return $this->contentUrl;
  }
  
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


class_alias(Thumbnail::class, 'Google_Service_Slides_Thumbnail');
