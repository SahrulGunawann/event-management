<?php


namespace Google\Service\TravelImpactModel;

class TypicalFlightEmissions extends \Google\Model
{
  protected $emissionsGramsPerPaxType = EmissionsGramsPerPax::class;
  protected $emissionsGramsPerPaxDataType = '';
  protected $marketType = Market::class;
  protected $marketDataType = '';

  
  public function setEmissionsGramsPerPax(EmissionsGramsPerPax $emissionsGramsPerPax)
  {
    $this->emissionsGramsPerPax = $emissionsGramsPerPax;
  }
  
  public function getEmissionsGramsPerPax()
  {
    return $this->emissionsGramsPerPax;
  }
  
  public function setMarket(Market $market)
  {
    $this->market = $market;
  }
  
  public function getMarket()
  {
    return $this->market;
  }
}


class_alias(TypicalFlightEmissions::class, 'Google_Service_TravelImpactModel_TypicalFlightEmissions');
