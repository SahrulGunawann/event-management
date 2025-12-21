<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1RoutingSummaryLeg extends \Google\Model
{
  
  public $distanceMeters;
  
  public $duration;

  
  public function setDistanceMeters($distanceMeters)
  {
    $this->distanceMeters = $distanceMeters;
  }
  
  public function getDistanceMeters()
  {
    return $this->distanceMeters;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
}


class_alias(GoogleMapsPlacesV1RoutingSummaryLeg::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1RoutingSummaryLeg');
