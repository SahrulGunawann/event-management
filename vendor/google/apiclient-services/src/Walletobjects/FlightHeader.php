<?php


namespace Google\Service\Walletobjects;

class FlightHeader extends \Google\Model
{
  protected $carrierType = FlightCarrier::class;
  protected $carrierDataType = '';
  
  public $flightNumber;
  
  public $flightNumberDisplayOverride;
  
  public $kind;
  protected $operatingCarrierType = FlightCarrier::class;
  protected $operatingCarrierDataType = '';
  
  public $operatingFlightNumber;

  
  public function setCarrier(FlightCarrier $carrier)
  {
    $this->carrier = $carrier;
  }
  
  public function getCarrier()
  {
    return $this->carrier;
  }
  
  public function setFlightNumber($flightNumber)
  {
    $this->flightNumber = $flightNumber;
  }
  
  public function getFlightNumber()
  {
    return $this->flightNumber;
  }
  
  public function setFlightNumberDisplayOverride($flightNumberDisplayOverride)
  {
    $this->flightNumberDisplayOverride = $flightNumberDisplayOverride;
  }
  
  public function getFlightNumberDisplayOverride()
  {
    return $this->flightNumberDisplayOverride;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOperatingCarrier(FlightCarrier $operatingCarrier)
  {
    $this->operatingCarrier = $operatingCarrier;
  }
  
  public function getOperatingCarrier()
  {
    return $this->operatingCarrier;
  }
  
  public function setOperatingFlightNumber($operatingFlightNumber)
  {
    $this->operatingFlightNumber = $operatingFlightNumber;
  }
  
  public function getOperatingFlightNumber()
  {
    return $this->operatingFlightNumber;
  }
}


class_alias(FlightHeader::class, 'Google_Service_Walletobjects_FlightHeader');
