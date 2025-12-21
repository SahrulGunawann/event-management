<?php


namespace Google\Service\DatabaseMigrationService;

class ListMigrationJobObjectsResponse extends \Google\Collection
{
  protected $collection_key = 'migrationJobObjects';
  protected $migrationJobObjectsType = MigrationJobObject::class;
  protected $migrationJobObjectsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMigrationJobObjects($migrationJobObjects)
  {
    $this->migrationJobObjects = $migrationJobObjects;
  }
  
  public function getMigrationJobObjects()
  {
    return $this->migrationJobObjects;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListMigrationJobObjectsResponse::class, 'Google_Service_DatabaseMigrationService_ListMigrationJobObjectsResponse');
