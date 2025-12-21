<?php


namespace Google\Service\BlockchainNodeEngine;

class EthereumEndpoints extends \Google\Model
{
  
  public $beaconApiEndpoint;
  
  public $beaconPrometheusMetricsApiEndpoint;
  
  public $executionClientPrometheusMetricsApiEndpoint;

  
  public function setBeaconApiEndpoint($beaconApiEndpoint)
  {
    $this->beaconApiEndpoint = $beaconApiEndpoint;
  }
  
  public function getBeaconApiEndpoint()
  {
    return $this->beaconApiEndpoint;
  }
  
  public function setBeaconPrometheusMetricsApiEndpoint($beaconPrometheusMetricsApiEndpoint)
  {
    $this->beaconPrometheusMetricsApiEndpoint = $beaconPrometheusMetricsApiEndpoint;
  }
  
  public function getBeaconPrometheusMetricsApiEndpoint()
  {
    return $this->beaconPrometheusMetricsApiEndpoint;
  }
  
  public function setExecutionClientPrometheusMetricsApiEndpoint($executionClientPrometheusMetricsApiEndpoint)
  {
    $this->executionClientPrometheusMetricsApiEndpoint = $executionClientPrometheusMetricsApiEndpoint;
  }
  
  public function getExecutionClientPrometheusMetricsApiEndpoint()
  {
    return $this->executionClientPrometheusMetricsApiEndpoint;
  }
}


class_alias(EthereumEndpoints::class, 'Google_Service_BlockchainNodeEngine_EthereumEndpoints');
