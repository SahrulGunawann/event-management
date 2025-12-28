<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1NormalizedVertex extends \Google\Model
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


class_alias(GoogleCloudDatalabelingV1beta1NormalizedVertex::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1NormalizedVertex');
