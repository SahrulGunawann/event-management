<?php


namespace Google\Service\TravelImpactModel;

class ComputeFlightEmissionsRequest extends \Google\Collection
{
  protected $collection_key = 'flights';
  protected $flightsType = Flight::class;
  protected $flightsDataType = 'array';

  
  public function setFlights($flights)
  {
    $this->flights = $flights;
  }
  
  public function getFlights()
  {
    return $this->flights;
  }
}


class_alias(ComputeFlightEmissionsRequest::class, 'Google_Service_TravelImpactModel_ComputeFlightEmissionsRequest');
