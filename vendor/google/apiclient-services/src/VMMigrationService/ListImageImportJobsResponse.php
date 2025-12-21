<?php


namespace Google\Service\VMMigrationService;

class ListImageImportJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $imageImportJobsType = ImageImportJob::class;
  protected $imageImportJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setImageImportJobs($imageImportJobs)
  {
    $this->imageImportJobs = $imageImportJobs;
  }
  
  public function getImageImportJobs()
  {
    return $this->imageImportJobs;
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


class_alias(ListImageImportJobsResponse::class, 'Google_Service_VMMigrationService_ListImageImportJobsResponse');
