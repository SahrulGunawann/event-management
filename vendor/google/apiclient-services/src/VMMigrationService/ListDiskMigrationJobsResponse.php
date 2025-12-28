<?php


namespace Google\Service\VMMigrationService;

class ListDiskMigrationJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $diskMigrationJobsType = DiskMigrationJob::class;
  protected $diskMigrationJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDiskMigrationJobs($diskMigrationJobs)
  {
    $this->diskMigrationJobs = $diskMigrationJobs;
  }
  
  public function getDiskMigrationJobs()
  {
    return $this->diskMigrationJobs;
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


class_alias(ListDiskMigrationJobsResponse::class, 'Google_Service_VMMigrationService_ListDiskMigrationJobsResponse');
