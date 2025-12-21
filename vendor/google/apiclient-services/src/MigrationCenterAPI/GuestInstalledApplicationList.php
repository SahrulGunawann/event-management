<?php


namespace Google\Service\MigrationCenterAPI;

class GuestInstalledApplicationList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = GuestInstalledApplication::class;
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


class_alias(GuestInstalledApplicationList::class, 'Google_Service_MigrationCenterAPI_GuestInstalledApplicationList');
