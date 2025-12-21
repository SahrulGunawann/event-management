<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchNearbyRequestLocationRestriction extends \Google\Model
{
  protected $circleType = GoogleMapsPlacesV1Circle::class;
  protected $circleDataType = '';

  
  public function setCircle(GoogleMapsPlacesV1Circle $circle)
  {
    $this->circle = $circle;
  }
  
  public function getCircle()
  {
    return $this->circle;
  }
}


class_alias(GoogleMapsPlacesV1SearchNearbyRequestLocationRestriction::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchNearbyRequestLocationRestriction');
