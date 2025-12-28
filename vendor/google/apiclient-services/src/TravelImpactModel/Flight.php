<?php


namespace Google\Service\TravelImpactModel;

class Flight extends \Google\Model
{
  protected $departureDateType = Date::class;
  protected $departureDateDataType = '';
  
  public $destination;
  
  public $flightNumber;
  
  public $operatingCarrierCode;
  
  public $origin;

  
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
  
  public function setFlightNumber($flightNumber)
  {
    $this->flightNumber = $flightNumber;
  }
  
  public function getFlightNumber()
  {
    return $this->flightNumber;
  }
  
  public function setOperatingCarrierCode($operatingCarrierCode)
  {
    $this->operatingCarrierCode = $operatingCarrierCode;
  }
  
  public function getOperatingCarrierCode()
  {
    return $this->operatingCarrierCode;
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


class_alias(Flight::class, 'Google_Service_TravelImpactModel_Flight');
