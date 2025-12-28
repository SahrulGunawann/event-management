<?php


namespace Google\Service\MigrationCenterAPI;

class NetworkConnectionList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = NetworkConnection::class;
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


class_alias(NetworkConnectionList::class, 'Google_Service_MigrationCenterAPI_NetworkConnectionList');
