<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListModelDeploymentMonitoringJobsResponse extends \Google\Collection
{
  protected $collection_key = 'modelDeploymentMonitoringJobs';
  protected $modelDeploymentMonitoringJobsType = GoogleCloudAiplatformV1ModelDeploymentMonitoringJob::class;
  protected $modelDeploymentMonitoringJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setModelDeploymentMonitoringJobs($modelDeploymentMonitoringJobs)
  {
    $this->modelDeploymentMonitoringJobs = $modelDeploymentMonitoringJobs;
  }
  
  public function getModelDeploymentMonitoringJobs()
  {
    return $this->modelDeploymentMonitoringJobs;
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


class_alias(GoogleCloudAiplatformV1ListModelDeploymentMonitoringJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListModelDeploymentMonitoringJobsResponse');
