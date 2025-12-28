<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListTuningJobsResponse extends \Google\Collection
{
  protected $collection_key = 'tuningJobs';
  
  public $nextPageToken;
  protected $tuningJobsType = GoogleCloudAiplatformV1TuningJob::class;
  protected $tuningJobsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTuningJobs($tuningJobs)
  {
    $this->tuningJobs = $tuningJobs;
  }
  
  public function getTuningJobs()
  {
    return $this->tuningJobs;
  }
}


class_alias(GoogleCloudAiplatformV1ListTuningJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListTuningJobsResponse');
