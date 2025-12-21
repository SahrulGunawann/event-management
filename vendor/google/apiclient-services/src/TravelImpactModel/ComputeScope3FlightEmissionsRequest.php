<?php


namespace Google\Service\TravelImpactModel;

class ComputeScope3FlightEmissionsRequest extends \Google\Collection
{
  protected $collection_key = 'flights';
  protected $flightsType = Scope3FlightSegment::class;
  protected $flightsDataType = 'array';
  protected $modelVersionType = ModelVersion::class;
  protected $modelVersionDataType = '';

  
  public function setFlights($flights)
  {
    $this->flights = $flights;
  }
  
  public function getFlights()
  {
    return $this->flights;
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


class_alias(ComputeScope3FlightEmissionsRequest::class, 'Google_Service_TravelImpactModel_ComputeScope3FlightEmissionsRequest');
