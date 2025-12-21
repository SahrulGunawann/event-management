<?php


namespace Google\Service\MigrationCenterAPI;

class FstabEntryList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = FstabEntry::class;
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


class_alias(FstabEntryList::class, 'Google_Service_MigrationCenterAPI_FstabEntryList');
