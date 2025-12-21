<?php


namespace Google\Service\MigrationCenterAPI;

class OpenFileList extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = OpenFileDetails::class;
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


class_alias(OpenFileList::class, 'Google_Service_MigrationCenterAPI_OpenFileList');
