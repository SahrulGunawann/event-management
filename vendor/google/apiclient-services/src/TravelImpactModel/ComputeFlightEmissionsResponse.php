<?php


namespace Google\Service\TravelImpactModel;

class ComputeFlightEmissionsResponse extends \Google\Collection
{
  protected $collection_key = 'flightEmissions';
  protected $flightEmissionsType = FlightWithEmissions::class;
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


class_alias(ComputeFlightEmissionsResponse::class, 'Google_Service_TravelImpactModel_ComputeFlightEmissionsResponse');
