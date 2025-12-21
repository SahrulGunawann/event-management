<?php


namespace Google\Service\Walletobjects;

class FlightCarrier extends \Google\Model
{
  protected $airlineAllianceLogoType = Image::class;
  protected $airlineAllianceLogoDataType = '';
  protected $airlineLogoType = Image::class;
  protected $airlineLogoDataType = '';
  protected $airlineNameType = LocalizedString::class;
  protected $airlineNameDataType = '';
  
  public $carrierIataCode;
  
  public $carrierIcaoCode;
  
  public $kind;
  protected $wideAirlineLogoType = Image::class;
  protected $wideAirlineLogoDataType = '';

  
  public function setAirlineAllianceLogo(Image $airlineAllianceLogo)
  {
    $this->airlineAllianceLogo = $airlineAllianceLogo;
  }
  
  public function getAirlineAllianceLogo()
  {
    return $this->airlineAllianceLogo;
  }
  
  public function setAirlineLogo(Image $airlineLogo)
  {
    $this->airlineLogo = $airlineLogo;
  }
  
  public function getAirlineLogo()
  {
    return $this->airlineLogo;
  }
  
  public function setAirlineName(LocalizedString $airlineName)
  {
    $this->airlineName = $airlineName;
  }
  
  public function getAirlineName()
  {
    return $this->airlineName;
  }
  
  public function setCarrierIataCode($carrierIataCode)
  {
    $this->carrierIataCode = $carrierIataCode;
  }
  
  public function getCarrierIataCode()
  {
    return $this->carrierIataCode;
  }
  
  public function setCarrierIcaoCode($carrierIcaoCode)
  {
    $this->carrierIcaoCode = $carrierIcaoCode;
  }
  
  public function getCarrierIcaoCode()
  {
    return $this->carrierIcaoCode;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setWideAirlineLogo(Image $wideAirlineLogo)
  {
    $this->wideAirlineLogo = $wideAirlineLogo;
  }
  
  public function getWideAirlineLogo()
  {
    return $this->wideAirlineLogo;
  }
}


class_alias(FlightCarrier::class, 'Google_Service_Walletobjects_FlightCarrier');
