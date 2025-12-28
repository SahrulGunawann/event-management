<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'identityMappingEntries';
  protected $identityMappingEntriesType = GoogleCloudDiscoveryengineV1IdentityMappingEntry::class;
  protected $identityMappingEntriesDataType = 'array';

  
  public function setIdentityMappingEntries($identityMappingEntries)
  {
    $this->identityMappingEntries = $identityMappingEntries;
  }
  
  public function getIdentityMappingEntries()
  {
    return $this->identityMappingEntries;
  }
}


class_alias(GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequestInlineSource');
