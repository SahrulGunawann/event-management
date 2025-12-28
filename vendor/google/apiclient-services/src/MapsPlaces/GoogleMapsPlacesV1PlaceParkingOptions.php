<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceParkingOptions extends \Google\Model
{
  
  public $freeGarageParking;
  
  public $freeParkingLot;
  
  public $freeStreetParking;
  
  public $paidGarageParking;
  
  public $paidParkingLot;
  
  public $paidStreetParking;
  
  public $valetParking;

  
  public function setFreeGarageParking($freeGarageParking)
  {
    $this->freeGarageParking = $freeGarageParking;
  }
  
  public function getFreeGarageParking()
  {
    return $this->freeGarageParking;
  }
  
  public function setFreeParkingLot($freeParkingLot)
  {
    $this->freeParkingLot = $freeParkingLot;
  }
  
  public function getFreeParkingLot()
  {
    return $this->freeParkingLot;
  }
  
  public function setFreeStreetParking($freeStreetParking)
  {
    $this->freeStreetParking = $freeStreetParking;
  }
  
  public function getFreeStreetParking()
  {
    return $this->freeStreetParking;
  }
  
  public function setPaidGarageParking($paidGarageParking)
  {
    $this->paidGarageParking = $paidGarageParking;
  }
  
  public function getPaidGarageParking()
  {
    return $this->paidGarageParking;
  }
  
  public function setPaidParkingLot($paidParkingLot)
  {
    $this->paidParkingLot = $paidParkingLot;
  }
  
  public function getPaidParkingLot()
  {
    return $this->paidParkingLot;
  }
  
  public function setPaidStreetParking($paidStreetParking)
  {
    $this->paidStreetParking = $paidStreetParking;
  }
  
  public function getPaidStreetParking()
  {
    return $this->paidStreetParking;
  }
  
  public function setValetParking($valetParking)
  {
    $this->valetParking = $valetParking;
  }
  
  public function getValetParking()
  {
    return $this->valetParking;
  }
}


class_alias(GoogleMapsPlacesV1PlaceParkingOptions::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceParkingOptions');
