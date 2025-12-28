<?php


namespace Google\Service\DatabaseMigrationService;

class ListMigrationJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $migrationJobsType = MigrationJob::class;
  protected $migrationJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMigrationJobs($migrationJobs)
  {
    $this->migrationJobs = $migrationJobs;
  }
  
  public function getMigrationJobs()
  {
    return $this->migrationJobs;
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


class_alias(ListMigrationJobsResponse::class, 'Google_Service_DatabaseMigrationService_ListMigrationJobsResponse');
