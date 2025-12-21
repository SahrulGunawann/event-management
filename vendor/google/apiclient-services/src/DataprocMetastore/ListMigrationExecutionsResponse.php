<?php


namespace Google\Service\DataprocMetastore;

class ListMigrationExecutionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $migrationExecutionsType = MigrationExecution::class;
  protected $migrationExecutionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMigrationExecutions($migrationExecutions)
  {
    $this->migrationExecutions = $migrationExecutions;
  }
  
  public function getMigrationExecutions()
  {
    return $this->migrationExecutions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListMigrationExecutionsResponse::class, 'Google_Service_DataprocMetastore_ListMigrationExecutionsResponse');
