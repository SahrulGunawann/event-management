<?php


namespace Google\Service\AreaInsights;

class Circle extends \Google\Model
{
  protected $latLngType = LatLng::class;
  protected $latLngDataType = '';
  
  public $place;
  
  public $radius;

  
  public function setLatLng(LatLng $latLng)
  {
    $this->latLng = $latLng;
  }
  
  public function getLatLng()
  {
    return $this->latLng;
  }
  
  public function setPlace($place)
  {
    $this->place = $place;
  }
  
  public function getPlace()
  {
    return $this->place;
  }
  
  public function setRadius($radius)
  {
    $this->radius = $radius;
  }
  
  public function getRadius()
  {
    return $this->radius;
  }
}


class_alias(Circle::class, 'Google_Service_AreaInsights_Circle');
