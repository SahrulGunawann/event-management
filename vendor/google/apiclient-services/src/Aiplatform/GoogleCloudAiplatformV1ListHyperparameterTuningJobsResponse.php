<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListHyperparameterTuningJobsResponse extends \Google\Collection
{
  protected $collection_key = 'hyperparameterTuningJobs';
  protected $hyperparameterTuningJobsType = GoogleCloudAiplatformV1HyperparameterTuningJob::class;
  protected $hyperparameterTuningJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setHyperparameterTuningJobs($hyperparameterTuningJobs)
  {
    $this->hyperparameterTuningJobs = $hyperparameterTuningJobs;
  }
  
  public function getHyperparameterTuningJobs()
  {
    return $this->hyperparameterTuningJobs;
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


class_alias(GoogleCloudAiplatformV1ListHyperparameterTuningJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListHyperparameterTuningJobsResponse');
