<?php


namespace Google\Service\TravelImpactModel;

class Scope3FlightEmissions extends \Google\Model
{
  
  public const SOURCE_SCOPE3_DATA_TYPE_UNSPECIFIED = 'SCOPE3_DATA_TYPE_UNSPECIFIED';
  
  public const SOURCE_TIM_EMISSIONS = 'TIM_EMISSIONS';
  
  public const SOURCE_TYPICAL_FLIGHT_EMISSIONS = 'TYPICAL_FLIGHT_EMISSIONS';
  
  public const SOURCE_DISTANCE_BASED_EMISSIONS = 'DISTANCE_BASED_EMISSIONS';
  protected $flightType = Scope3FlightSegment::class;
  protected $flightDataType = '';
  
  public $source;
  
  public $ttwEmissionsGramsPerPax;
  
  public $wttEmissionsGramsPerPax;
  
  public $wtwEmissionsGramsPerPax;

  
  public function setFlight(Scope3FlightSegment $flight)
  {
    $this->flight = $flight;
  }
  
  public function getFlight()
  {
    return $this->flight;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTtwEmissionsGramsPerPax($ttwEmissionsGramsPerPax)
  {
    $this->ttwEmissionsGramsPerPax = $ttwEmissionsGramsPerPax;
  }
  
  public function getTtwEmissionsGramsPerPax()
  {
    return $this->ttwEmissionsGramsPerPax;
  }
  
  public function setWttEmissionsGramsPerPax($wttEmissionsGramsPerPax)
  {
    $this->wttEmissionsGramsPerPax = $wttEmissionsGramsPerPax;
  }
  
  public function getWttEmissionsGramsPerPax()
  {
    return $this->wttEmissionsGramsPerPax;
  }
  
  public function setWtwEmissionsGramsPerPax($wtwEmissionsGramsPerPax)
  {
    $this->wtwEmissionsGramsPerPax = $wtwEmissionsGramsPerPax;
  }
  
  public function getWtwEmissionsGramsPerPax()
  {
    return $this->wtwEmissionsGramsPerPax;
  }
}


class_alias(Scope3FlightEmissions::class, 'Google_Service_TravelImpactModel_Scope3FlightEmissions');
