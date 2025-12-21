<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1Circle extends \Google\Model
{
  protected $centerType = GoogleTypeLatLng::class;
  protected $centerDataType = '';
  
  public $radius;

  
  public function setCenter(GoogleTypeLatLng $center)
  {
    $this->center = $center;
  }
  
  public function getCenter()
  {
    return $this->center;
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


class_alias(GoogleMapsPlacesV1Circle::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1Circle');
