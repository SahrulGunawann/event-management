<?php


namespace Google\Service\MigrationCenterAPI;

class HostsEntryList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = HostsEntry::class;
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


class_alias(HostsEntryList::class, 'Google_Service_MigrationCenterAPI_HostsEntryList');
