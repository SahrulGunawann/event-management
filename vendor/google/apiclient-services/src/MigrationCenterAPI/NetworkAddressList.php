<?php


namespace Google\Service\MigrationCenterAPI;

class NetworkAddressList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = NetworkAddress::class;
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


class_alias(NetworkAddressList::class, 'Google_Service_MigrationCenterAPI_NetworkAddressList');
