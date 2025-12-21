<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Image extends \Google\Model
{
  
  public $height;
  
  public $uri;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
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


class_alias(GoogleCloudRetailV2Image::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Image');
