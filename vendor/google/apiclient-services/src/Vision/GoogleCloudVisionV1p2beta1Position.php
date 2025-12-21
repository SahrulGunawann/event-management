<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1Position extends \Google\Model
{
  
  public $x;
  
  public $y;
  
  public $z;

  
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
  
  public function setZ($z)
  {
    $this->z = $z;
  }
  
  public function getZ()
  {
    return $this->z;
  }
}


class_alias(GoogleCloudVisionV1p2beta1Position::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1Position');
