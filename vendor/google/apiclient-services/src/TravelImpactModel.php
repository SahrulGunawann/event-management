<?php


namespace Google\Service;

use Google\Client;


class TravelImpactModel extends \Google\Service
{


  public $flights;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://travelimpactmodel.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://travelimpactmodel.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'travelimpactmodel';

    $this->flights = new TravelImpactModel\Resource\Flights(
        $this,
        $this->serviceName,
        'flights',
        [
          'methods' => [
            'computeFlightEmissions' => [
              'path' => 'v1/flights:computeFlightEmissions',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'computeScope3FlightEmissions' => [
              'path' => 'v1/flights:computeScope3FlightEmissions',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'computeTypicalFlightEmissions' => [
              'path' => 'v1/flights:computeTypicalFlightEmissions',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(TravelImpactModel::class, 'Google_Service_TravelImpactModel');
