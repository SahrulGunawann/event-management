<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlacePlusCode extends \Google\Model
{
  
  public $compoundCode;
  
  public $globalCode;

  
  public function setCompoundCode($compoundCode)
  {
    $this->compoundCode = $compoundCode;
  }
  
  public function getCompoundCode()
  {
    return $this->compoundCode;
  }
  
  public function setGlobalCode($globalCode)
  {
    $this->globalCode = $globalCode;
  }
  
  public function getGlobalCode()
  {
    return $this->globalCode;
  }
}


class_alias(GoogleMapsPlacesV1PlacePlusCode::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlacePlusCode');
