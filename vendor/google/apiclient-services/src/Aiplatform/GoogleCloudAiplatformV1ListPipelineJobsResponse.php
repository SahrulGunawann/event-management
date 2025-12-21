<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListPipelineJobsResponse extends \Google\Collection
{
  protected $collection_key = 'pipelineJobs';
  
  public $nextPageToken;
  protected $pipelineJobsType = GoogleCloudAiplatformV1PipelineJob::class;
  protected $pipelineJobsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPipelineJobs($pipelineJobs)
  {
    $this->pipelineJobs = $pipelineJobs;
  }
  
  public function getPipelineJobs()
  {
    return $this->pipelineJobs;
  }
}


class_alias(GoogleCloudAiplatformV1ListPipelineJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListPipelineJobsResponse');
