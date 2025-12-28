<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListBatchPredictionJobsResponse extends \Google\Collection
{
  protected $collection_key = 'batchPredictionJobs';
  protected $batchPredictionJobsType = GoogleCloudAiplatformV1BatchPredictionJob::class;
  protected $batchPredictionJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBatchPredictionJobs($batchPredictionJobs)
  {
    $this->batchPredictionJobs = $batchPredictionJobs;
  }
  
  public function getBatchPredictionJobs()
  {
    return $this->batchPredictionJobs;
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


class_alias(GoogleCloudAiplatformV1ListBatchPredictionJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListBatchPredictionJobsResponse');
