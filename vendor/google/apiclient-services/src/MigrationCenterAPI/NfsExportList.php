<?php


namespace Google\Service\MigrationCenterAPI;

class NfsExportList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = NfsExport::class;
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


class_alias(NfsExportList::class, 'Google_Service_MigrationCenterAPI_NfsExportList');
