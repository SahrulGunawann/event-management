<?php


namespace Google\Service\PolyService;

class Quaternion extends \Google\Model
{
  public $w;
  public $x;
  public $y;
  public $z;

  public function setW($w)
  {
    $this->w = $w;
  }
  public function getW()
  {
    return $this->w;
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


class_alias(Quaternion::class, 'Google_Service_PolyService_Quaternion');
