<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaImportSuggestionDenyListEntriesRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = GoogleCloudDiscoveryengineV1betaSuggestionDenyListEntry::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaImportSuggestionDenyListEntriesRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaImportSuggestionDenyListEntriesRequestInlineSource');
