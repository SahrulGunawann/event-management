<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListDataLabelingJobsResponse extends \Google\Collection
{
  protected $collection_key = 'dataLabelingJobs';
  protected $dataLabelingJobsType = GoogleCloudAiplatformV1DataLabelingJob::class;
  protected $dataLabelingJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataLabelingJobs($dataLabelingJobs)
  {
    $this->dataLabelingJobs = $dataLabelingJobs;
  }
  
  public function getDataLabelingJobs()
  {
    return $this->dataLabelingJobs;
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


class_alias(GoogleCloudAiplatformV1ListDataLabelingJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListDataLabelingJobsResponse');
