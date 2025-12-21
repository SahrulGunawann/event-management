<?php


namespace Google\Service\MigrationCenterAPI;

class RunningServiceList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = RunningService::class;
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


class_alias(RunningServiceList::class, 'Google_Service_MigrationCenterAPI_RunningServiceList');
