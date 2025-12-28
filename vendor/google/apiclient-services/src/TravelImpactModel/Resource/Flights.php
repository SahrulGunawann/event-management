<?php


namespace Google\Service\TravelImpactModel\Resource;

use Google\Service\TravelImpactModel\ComputeFlightEmissionsRequest;
use Google\Service\TravelImpactModel\ComputeFlightEmissionsResponse;
use Google\Service\TravelImpactModel\ComputeScope3FlightEmissionsRequest;
use Google\Service\TravelImpactModel\ComputeScope3FlightEmissionsResponse;
use Google\Service\TravelImpactModel\ComputeTypicalFlightEmissionsRequest;
use Google\Service\TravelImpactModel\ComputeTypicalFlightEmissionsResponse;


class Flights extends \Google\Service\Resource
{
  
  public function computeFlightEmissions(ComputeFlightEmissionsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeFlightEmissions', [$params], ComputeFlightEmissionsResponse::class);
  }
  
  public function computeScope3FlightEmissions(ComputeScope3FlightEmissionsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeScope3FlightEmissions', [$params], ComputeScope3FlightEmissionsResponse::class);
  }
  
  public function computeTypicalFlightEmissions(ComputeTypicalFlightEmissionsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeTypicalFlightEmissions', [$params], ComputeTypicalFlightEmissionsResponse::class);
  }
}


class_alias(Flights::class, 'Google_Service_TravelImpactModel_Resource_Flights');
