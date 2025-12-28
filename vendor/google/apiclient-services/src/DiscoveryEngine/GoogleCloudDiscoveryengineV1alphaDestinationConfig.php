<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDestinationConfig extends \Google\Collection
{
  protected $collection_key = 'destinations';
  protected $destinationsType = GoogleCloudDiscoveryengineV1alphaDestinationConfigDestination::class;
  protected $destinationsDataType = 'array';
  
  public $jsonParams;
  
  public $key;
  
  public $params;

  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setJsonParams($jsonParams)
  {
    $this->jsonParams = $jsonParams;
  }
  
  public function getJsonParams()
  {
    return $this->jsonParams;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDestinationConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDestinationConfig');
