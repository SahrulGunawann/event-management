<?php


namespace Google\Service\CloudKMS;

class ListImportJobsResponse extends \Google\Collection
{
  protected $collection_key = 'importJobs';
  protected $importJobsType = ImportJob::class;
  protected $importJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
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
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListImportJobsResponse::class, 'Google_Service_CloudKMS_ListImportJobsResponse');
