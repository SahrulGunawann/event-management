<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1RouteModifiers extends \Google\Model
{
  
  public $avoidFerries;
  
  public $avoidHighways;
  
  public $avoidIndoor;
  
  public $avoidTolls;

  
  public function setAvoidFerries($avoidFerries)
  {
    $this->avoidFerries = $avoidFerries;
  }
  
  public function getAvoidFerries()
  {
    return $this->avoidFerries;
  }
  
  public function setAvoidHighways($avoidHighways)
  {
    $this->avoidHighways = $avoidHighways;
  }
  
  public function getAvoidHighways()
  {
    return $this->avoidHighways;
  }
  
  public function setAvoidIndoor($avoidIndoor)
  {
    $this->avoidIndoor = $avoidIndoor;
  }
  
  public function getAvoidIndoor()
  {
    return $this->avoidIndoor;
  }
  
  public function setAvoidTolls($avoidTolls)
  {
    $this->avoidTolls = $avoidTolls;
  }
  
  public function getAvoidTolls()
  {
    return $this->avoidTolls;
  }
}


class_alias(GoogleMapsPlacesV1RouteModifiers::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1RouteModifiers');
