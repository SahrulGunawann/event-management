<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListCustomJobsResponse extends \Google\Collection
{
  protected $collection_key = 'customJobs';
  protected $customJobsType = GoogleCloudAiplatformV1CustomJob::class;
  protected $customJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomJobs($customJobs)
  {
    $this->customJobs = $customJobs;
  }
  
  public function getCustomJobs()
  {
    return $this->customJobs;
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


class_alias(GoogleCloudAiplatformV1ListCustomJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListCustomJobsResponse');
