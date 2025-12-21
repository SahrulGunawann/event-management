<?php


namespace Google\Service\TravelImpactModel;

class ComputeScope3FlightEmissionsResponse extends \Google\Collection
{
  protected $collection_key = 'flightEmissions';
  protected $flightEmissionsType = Scope3FlightEmissions::class;
  protected $flightEmissionsDataType = 'array';
  protected $modelVersionType = ModelVersion::class;
  protected $modelVersionDataType = '';

  
  public function setFlightEmissions($flightEmissions)
  {
    $this->flightEmissions = $flightEmissions;
  }
  
  public function getFlightEmissions()
  {
    return $this->flightEmissions;
  }
  
  public function setModelVersion(ModelVersion $modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
}


class_alias(ComputeScope3FlightEmissionsResponse::class, 'Google_Service_TravelImpactModel_ComputeScope3FlightEmissionsResponse');
