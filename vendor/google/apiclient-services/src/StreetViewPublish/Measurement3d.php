<?php


namespace Google\Service\StreetViewPublish;

class Measurement3d extends \Google\Model
{
  
  public $captureTime;
  
  public $x;
  
  public $y;
  
  public $z;

  
  public function setCaptureTime($captureTime)
  {
    $this->captureTime = $captureTime;
  }
  
  public function getCaptureTime()
  {
    return $this->captureTime;
  }
  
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


class_alias(Measurement3d::class, 'Google_Service_StreetViewPublish_Measurement3d');
