<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListZonesResponse extends \Google\Collection
{
  protected $collection_key = 'zones';
  
  public $nextPageToken;
  protected $zonesType = GoogleCloudDataplexV1Zone::class;
  protected $zonesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(GoogleCloudDataplexV1ListZonesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListZonesResponse');
