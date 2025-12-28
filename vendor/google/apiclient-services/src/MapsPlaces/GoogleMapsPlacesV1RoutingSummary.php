<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1RoutingSummary extends \Google\Collection
{
  protected $collection_key = 'legs';
  
  public $directionsUri;
  protected $legsType = GoogleMapsPlacesV1RoutingSummaryLeg::class;
  protected $legsDataType = 'array';

  
  public function setDirectionsUri($directionsUri)
  {
    $this->directionsUri = $directionsUri;
  }
  
  public function getDirectionsUri()
  {
    return $this->directionsUri;
  }
  
  public function setLegs($legs)
  {
    $this->legs = $legs;
  }
  
  public function getLegs()
  {
    return $this->legs;
  }
}


class_alias(GoogleMapsPlacesV1RoutingSummary::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1RoutingSummary');
