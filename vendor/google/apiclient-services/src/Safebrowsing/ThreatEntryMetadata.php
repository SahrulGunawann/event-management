<?php


namespace Google\Service\Safebrowsing;

class ThreatEntryMetadata extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = MetadataEntry::class;
  protected $entriesDataType = 'array';
  public $entries;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(ThreatEntryMetadata::class, 'Google_Service_Safebrowsing_ThreatEntryMetadata');
