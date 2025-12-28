<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1Image extends \Google\Model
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


class_alias(GoogleCloudRecommendationengineV1beta1Image::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1Image');
