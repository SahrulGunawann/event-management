<?php


namespace Google\Service\BlockchainNodeEngine;

class PolygonEndpoints extends \Google\Model
{
  
  public $blockProducerClientMetricsApiEndpoint;

  
  public function setBlockProducerClientMetricsApiEndpoint($blockProducerClientMetricsApiEndpoint)
  {
    $this->blockProducerClientMetricsApiEndpoint = $blockProducerClientMetricsApiEndpoint;
  }
  
  public function getBlockProducerClientMetricsApiEndpoint()
  {
    return $this->blockProducerClientMetricsApiEndpoint;
  }
}


class_alias(PolygonEndpoints::class, 'Google_Service_BlockchainNodeEngine_PolygonEndpoints');
