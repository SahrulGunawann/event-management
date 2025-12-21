<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchTextRequestLocation extends \Google\Model
{
  protected $rectangleType = GoogleGeoTypeViewport::class;
  protected $rectangleDataType = '';
  
  public $strictRestriction;

  
  public function setRectangle(GoogleGeoTypeViewport $rectangle)
  {
    $this->rectangle = $rectangle;
  }
  
  public function getRectangle()
  {
    return $this->rectangle;
  }
  
  public function setStrictRestriction($strictRestriction)
  {
    $this->strictRestriction = $strictRestriction;
  }
  
  public function getStrictRestriction()
  {
    return $this->strictRestriction;
  }
}


class_alias(GoogleMapsPlacesV1SearchTextRequestLocation::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchTextRequestLocation');
