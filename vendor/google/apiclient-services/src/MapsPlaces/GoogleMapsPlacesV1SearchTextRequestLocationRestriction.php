<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchTextRequestLocationRestriction extends \Google\Model
{
  protected $rectangleType = GoogleGeoTypeViewport::class;
  protected $rectangleDataType = '';

  
  public function setRectangle(GoogleGeoTypeViewport $rectangle)
  {
    $this->rectangle = $rectangle;
  }
  
  public function getRectangle()
  {
    return $this->rectangle;
  }
}


class_alias(GoogleMapsPlacesV1SearchTextRequestLocationRestriction::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchTextRequestLocationRestriction');
