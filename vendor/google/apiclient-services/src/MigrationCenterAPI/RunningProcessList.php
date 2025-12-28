<?php


namespace Google\Service\MigrationCenterAPI;

class RunningProcessList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = RunningProcess::class;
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


class_alias(RunningProcessList::class, 'Google_Service_MigrationCenterAPI_RunningProcessList');
