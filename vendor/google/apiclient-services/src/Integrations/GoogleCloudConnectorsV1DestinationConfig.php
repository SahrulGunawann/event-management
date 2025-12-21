<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1DestinationConfig extends \Google\Collection
{
  protected $collection_key = 'destinations';
  protected $destinationsType = GoogleCloudConnectorsV1Destination::class;
  protected $destinationsDataType = 'array';
  
  public $key;

  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(GoogleCloudConnectorsV1DestinationConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1DestinationConfig');
