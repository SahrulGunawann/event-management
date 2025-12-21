<?php


namespace Google\Service\MigrationCenterAPI;

class ListImportJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $importJobsType = ImportJob::class;
  protected $importJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setImportJobs($importJobs)
  {
    $this->importJobs = $importJobs;
  }
  
  public function getImportJobs()
  {
    return $this->importJobs;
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


class_alias(ListImportJobsResponse::class, 'Google_Service_MigrationCenterAPI_ListImportJobsResponse');
