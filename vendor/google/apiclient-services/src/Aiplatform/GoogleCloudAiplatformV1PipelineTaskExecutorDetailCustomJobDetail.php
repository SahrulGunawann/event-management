<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineTaskExecutorDetailCustomJobDetail extends \Google\Collection
{
  protected $collection_key = 'failedJobs';
  
  public $failedJobs;
  
  public $job;

  
  public function setFailedJobs($failedJobs)
  {
    $this->failedJobs = $failedJobs;
  }
  
  public function getFailedJobs()
  {
    return $this->failedJobs;
  }
  
  public function setJob($job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineTaskExecutorDetailCustomJobDetail::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineTaskExecutorDetailCustomJobDetail');
