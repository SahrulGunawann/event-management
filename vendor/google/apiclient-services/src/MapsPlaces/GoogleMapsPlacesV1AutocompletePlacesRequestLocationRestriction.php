<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AutocompletePlacesRequestLocationRestriction extends \Google\Model
{
  protected $circleType = GoogleMapsPlacesV1Circle::class;
  protected $circleDataType = '';
  protected $rectangleType = GoogleGeoTypeViewport::class;
  protected $rectangleDataType = '';

  
  public function setCircle(GoogleMapsPlacesV1Circle $circle)
  {
    $this->circle = $circle;
  }
  
  public function getCircle()
  {
    return $this->circle;
  }
  
  public function setRectangle(GoogleGeoTypeViewport $rectangle)
  {
    $this->rectangle = $rectangle;
  }
  
  public function getRectangle()
  {
    return $this->rectangle;
  }
}


class_alias(GoogleMapsPlacesV1AutocompletePlacesRequestLocationRestriction::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AutocompletePlacesRequestLocationRestriction');
