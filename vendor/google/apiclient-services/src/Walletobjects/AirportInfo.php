<?php


namespace Google\Service\Walletobjects;

class AirportInfo extends \Google\Model
{
  
  public $airportIataCode;
  protected $airportNameOverrideType = LocalizedString::class;
  protected $airportNameOverrideDataType = '';
  
  public $gate;
  
  public $kind;
  
  public $terminal;

  
  public function setAirportIataCode($airportIataCode)
  {
    $this->airportIataCode = $airportIataCode;
  }
  
  public function getAirportIataCode()
  {
    return $this->airportIataCode;
  }
  
  public function setAirportNameOverride(LocalizedString $airportNameOverride)
  {
    $this->airportNameOverride = $airportNameOverride;
  }
  
  public function getAirportNameOverride()
  {
    return $this->airportNameOverride;
  }
  
  public function setGate($gate)
  {
    $this->gate = $gate;
  }
  
  public function getGate()
  {
    return $this->gate;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTerminal($terminal)
  {
    $this->terminal = $terminal;
  }
  
  public function getTerminal()
  {
    return $this->terminal;
  }
}


class_alias(AirportInfo::class, 'Google_Service_Walletobjects_AirportInfo');
