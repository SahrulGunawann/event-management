<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1RunPipelineResponse extends \Google\Model
{
  protected $jobType = GoogleCloudDatapipelinesV1Job::class;
  protected $jobDataType = '';

  
  public function setJob(GoogleCloudDatapipelinesV1Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
}


class_alias(GoogleCloudDatapipelinesV1RunPipelineResponse::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1RunPipelineResponse');
