<?php


namespace Google\Service\MigrationCenterAPI;

class DiskPartitionList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = DiskPartition::class;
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


class_alias(DiskPartitionList::class, 'Google_Service_MigrationCenterAPI_DiskPartitionList');
