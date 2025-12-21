<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchNearbyResponse extends \Google\Collection
{
  protected $collection_key = 'routingSummaries';
  protected $placesType = GoogleMapsPlacesV1Place::class;
  protected $placesDataType = 'array';
  protected $routingSummariesType = GoogleMapsPlacesV1RoutingSummary::class;
  protected $routingSummariesDataType = 'array';

  
  public function setPlaces($places)
  {
    $this->places = $places;
  }
  
  public function getPlaces()
  {
    return $this->places;
  }
  
  public function setRoutingSummaries($routingSummaries)
  {
    $this->routingSummaries = $routingSummaries;
  }
  
  public function getRoutingSummaries()
  {
    return $this->routingSummaries;
  }
}


class_alias(GoogleMapsPlacesV1SearchNearbyResponse::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchNearbyResponse');
