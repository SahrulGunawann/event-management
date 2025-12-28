<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ImportSuggestionDenyListEntriesRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = GoogleCloudDiscoveryengineV1SuggestionDenyListEntry::class;
  protected $entriesDataType = 'array';

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ImportSuggestionDenyListEntriesRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ImportSuggestionDenyListEntriesRequestInlineSource');
