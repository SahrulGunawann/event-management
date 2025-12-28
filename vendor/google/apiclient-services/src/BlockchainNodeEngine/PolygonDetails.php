<?php


namespace Google\Service\BlockchainNodeEngine;

class PolygonDetails extends \Google\Model
{
  protected $additionalEndpointsType = PolygonEndpoints::class;
  protected $additionalEndpointsDataType = '';
  
  public $blockProducerClient;
  
  public $network;
  
  public $nodeType;
  
  public $validationClient;

  
  public function setAdditionalEndpoints(PolygonEndpoints $additionalEndpoints)
  {
    $this->additionalEndpoints = $additionalEndpoints;
  }
  
  public function getAdditionalEndpoints()
  {
    return $this->additionalEndpoints;
  }
  
  public function setBlockProducerClient($blockProducerClient)
  {
    $this->blockProducerClient = $blockProducerClient;
  }
  
  public function getBlockProducerClient()
  {
    return $this->blockProducerClient;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNodeType($nodeType)
  {
    $this->nodeType = $nodeType;
  }
  
  public function getNodeType()
  {
    return $this->nodeType;
  }
  
  public function setValidationClient($validationClient)
  {
    $this->validationClient = $validationClient;
  }
  
  public function getValidationClient()
  {
    return $this->validationClient;
  }
}


class_alias(PolygonDetails::class, 'Google_Service_BlockchainNodeEngine_PolygonDetails');
