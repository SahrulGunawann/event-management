<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1ContextualContentJustificationBusinessAvailabilityAttributesJustification extends \Google\Model
{
  
  public $delivery;
  
  public $dineIn;
  
  public $takeout;

  
  public function setDelivery($delivery)
  {
    $this->delivery = $delivery;
  }
  
  public function getDelivery()
  {
    return $this->delivery;
  }
  
  public function setDineIn($dineIn)
  {
    $this->dineIn = $dineIn;
  }
  
  public function getDineIn()
  {
    return $this->dineIn;
  }
  
  public function setTakeout($takeout)
  {
    $this->takeout = $takeout;
  }
  
  public function getTakeout()
  {
    return $this->takeout;
  }
}


class_alias(GoogleMapsPlacesV1ContextualContentJustificationBusinessAvailabilityAttributesJustification::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1ContextualContentJustificationBusinessAvailabilityAttributesJustification');
