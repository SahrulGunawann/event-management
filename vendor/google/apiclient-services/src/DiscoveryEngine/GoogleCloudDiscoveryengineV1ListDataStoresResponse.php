<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListDataStoresResponse extends \Google\Collection
{
  protected $collection_key = 'dataStores';
  protected $dataStoresType = GoogleCloudDiscoveryengineV1DataStore::class;
  protected $dataStoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataStores($dataStores)
  {
    $this->dataStores = $dataStores;
  }
  
  public function getDataStores()
  {
    return $this->dataStores;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ListDataStoresResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListDataStoresResponse');
