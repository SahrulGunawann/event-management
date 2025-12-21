<?php


namespace Google\Service\MigrationCenterAPI;

class NetworkAdapterList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = NetworkAdapterDetails::class;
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


class_alias(NetworkAdapterList::class, 'Google_Service_MigrationCenterAPI_NetworkAdapterList');
