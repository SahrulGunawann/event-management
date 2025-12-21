<?php


namespace Google\Service\OSConfig;

class ListPatchJobsResponse extends \Google\Collection
{
  protected $collection_key = 'patchJobs';
  
  public $nextPageToken;
  protected $patchJobsType = PatchJob::class;
  protected $patchJobsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPatchJobs($patchJobs)
  {
    $this->patchJobs = $patchJobs;
  }
  
  public function getPatchJobs()
  {
    return $this->patchJobs;
  }
}


class_alias(ListPatchJobsResponse::class, 'Google_Service_OSConfig_ListPatchJobsResponse');
