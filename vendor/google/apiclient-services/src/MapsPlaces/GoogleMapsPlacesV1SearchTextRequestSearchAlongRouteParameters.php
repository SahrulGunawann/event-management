<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchTextRequestSearchAlongRouteParameters extends \Google\Model
{
  protected $polylineType = GoogleMapsPlacesV1Polyline::class;
  protected $polylineDataType = '';

  
  public function setPolyline(GoogleMapsPlacesV1Polyline $polyline)
  {
    $this->polyline = $polyline;
  }
  
  public function getPolyline()
  {
    return $this->polyline;
  }
}


class_alias(GoogleMapsPlacesV1SearchTextRequestSearchAlongRouteParameters::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchTextRequestSearchAlongRouteParameters');
