<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceAccessibilityOptions extends \Google\Model
{
  
  public $wheelchairAccessibleEntrance;
  
  public $wheelchairAccessibleParking;
  
  public $wheelchairAccessibleRestroom;
  
  public $wheelchairAccessibleSeating;

  
  public function setWheelchairAccessibleEntrance($wheelchairAccessibleEntrance)
  {
    $this->wheelchairAccessibleEntrance = $wheelchairAccessibleEntrance;
  }
  
  public function getWheelchairAccessibleEntrance()
  {
    return $this->wheelchairAccessibleEntrance;
  }
  
  public function setWheelchairAccessibleParking($wheelchairAccessibleParking)
  {
    $this->wheelchairAccessibleParking = $wheelchairAccessibleParking;
  }
  
  public function getWheelchairAccessibleParking()
  {
    return $this->wheelchairAccessibleParking;
  }
  
  public function setWheelchairAccessibleRestroom($wheelchairAccessibleRestroom)
  {
    $this->wheelchairAccessibleRestroom = $wheelchairAccessibleRestroom;
  }
  
  public function getWheelchairAccessibleRestroom()
  {
    return $this->wheelchairAccessibleRestroom;
  }
  
  public function setWheelchairAccessibleSeating($wheelchairAccessibleSeating)
  {
    $this->wheelchairAccessibleSeating = $wheelchairAccessibleSeating;
  }
  
  public function getWheelchairAccessibleSeating()
  {
    return $this->wheelchairAccessibleSeating;
  }
}


class_alias(GoogleMapsPlacesV1PlaceAccessibilityOptions::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceAccessibilityOptions');
