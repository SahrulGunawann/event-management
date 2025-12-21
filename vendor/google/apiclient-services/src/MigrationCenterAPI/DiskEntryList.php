<?php


namespace Google\Service\MigrationCenterAPI;

class DiskEntryList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = DiskEntry::class;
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


class_alias(DiskEntryList::class, 'Google_Service_MigrationCenterAPI_DiskEntryList');
