<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListIdentityMappingsResponse extends \Google\Collection
{
  protected $collection_key = 'identityMappingEntries';
  protected $identityMappingEntriesType = GoogleCloudDiscoveryengineV1IdentityMappingEntry::class;
  protected $identityMappingEntriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setIdentityMappingEntries($identityMappingEntries)
  {
    $this->identityMappingEntries = $identityMappingEntries;
  }
  
  public function getIdentityMappingEntries()
  {
    return $this->identityMappingEntries;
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


class_alias(GoogleCloudDiscoveryengineV1ListIdentityMappingsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListIdentityMappingsResponse');
