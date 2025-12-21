<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1NormalizedVertex extends \Google\Model
{
  
  public $x;
  
  public $y;

  
  public function setX($x)
  {
    $this->x = $x;
  }
  
  public function getX()
  {
    return $this->x;
  }
  
  public function setY($y)
  {
    $this->y = $y;
  }
  
  public function getY()
  {
    return $this->y;
  }
}


class_alias(GoogleCloudVisionV1p3beta1NormalizedVertex::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1NormalizedVertex');
