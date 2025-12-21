<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1Int32Range extends \Google\Model
{
  
  public $max;
  
  public $min;

  
  public function setMax($max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin($min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
}


class_alias(GoogleMapsPlacesV1Int32Range::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1Int32Range');
