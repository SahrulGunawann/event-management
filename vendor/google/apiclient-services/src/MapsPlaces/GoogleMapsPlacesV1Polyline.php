<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1Polyline extends \Google\Model
{
  
  public $encodedPolyline;

  
  public function setEncodedPolyline($encodedPolyline)
  {
    $this->encodedPolyline = $encodedPolyline;
  }
  
  public function getEncodedPolyline()
  {
    return $this->encodedPolyline;
  }
}


class_alias(GoogleMapsPlacesV1Polyline::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1Polyline');
