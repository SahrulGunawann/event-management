<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListNasJobsResponse extends \Google\Collection
{
  protected $collection_key = 'nasJobs';
  protected $nasJobsType = GoogleCloudAiplatformV1NasJob::class;
  protected $nasJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setNasJobs($nasJobs)
  {
    $this->nasJobs = $nasJobs;
  }
  
  public function getNasJobs()
  {
    return $this->nasJobs;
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


class_alias(GoogleCloudAiplatformV1ListNasJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListNasJobsResponse');
