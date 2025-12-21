<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListIdentityMappingStoresResponse extends \Google\Collection
{
  protected $collection_key = 'identityMappingStores';
  protected $identityMappingStoresType = GoogleCloudDiscoveryengineV1IdentityMappingStore::class;
  protected $identityMappingStoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setIdentityMappingStores($identityMappingStores)
  {
    $this->identityMappingStores = $identityMappingStores;
  }
  
  public function getIdentityMappingStores()
  {
    return $this->identityMappingStores;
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


class_alias(GoogleCloudDiscoveryengineV1ListIdentityMappingStoresResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListIdentityMappingStoresResponse');
