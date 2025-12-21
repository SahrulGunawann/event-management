<?php


namespace Google\Service\TravelImpactModel;

class Scope3FlightSegment extends \Google\Model
{
  
  public const CABIN_CLASS_CABIN_CLASS_UNSPECIFIED = 'CABIN_CLASS_UNSPECIFIED';
  
  public const CABIN_CLASS_ECONOMY = 'ECONOMY';
  
  public const CABIN_CLASS_PREMIUM_ECONOMY = 'PREMIUM_ECONOMY';
  
  public const CABIN_CLASS_BUSINESS = 'BUSINESS';
  
  public const CABIN_CLASS_FIRST = 'FIRST';
  
  public $cabinClass;
  
  public $carrierCode;
  protected $departureDateType = Date::class;
  protected $departureDateDataType = '';
  
  public $destination;
  
  public $distanceKm;
  
  public $flightNumber;
  
  public $origin;

  
  public function setCabinClass($cabinClass)
  {
    $this->cabinClass = $cabinClass;
  }
  
  public function getCabinClass()
  {
    return $this->cabinClass;
  }
  
  public function setCarrierCode($carrierCode)
  {
    $this->carrierCode = $carrierCode;
  }
  
  public function getCarrierCode()
  {
    return $this->carrierCode;
  }
  
  public function setDepartureDate(Date $departureDate)
  {
    $this->departureDate = $departureDate;
  }
  
  public function getDepartureDate()
  {
    return $this->departureDate;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDistanceKm($distanceKm)
  {
    $this->distanceKm = $distanceKm;
  }
  
  public function getDistanceKm()
  {
    return $this->distanceKm;
  }
  
  public function setFlightNumber($flightNumber)
  {
    $this->flightNumber = $flightNumber;
  }
  
  public function getFlightNumber()
  {
    return $this->flightNumber;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
}


class_alias(Scope3FlightSegment::class, 'Google_Service_TravelImpactModel_Scope3FlightSegment');
