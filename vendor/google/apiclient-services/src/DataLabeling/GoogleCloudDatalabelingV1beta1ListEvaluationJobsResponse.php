<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListEvaluationJobsResponse extends \Google\Collection
{
  protected $collection_key = 'evaluationJobs';
  protected $evaluationJobsType = GoogleCloudDatalabelingV1beta1EvaluationJob::class;
  protected $evaluationJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEvaluationJobs($evaluationJobs)
  {
    $this->evaluationJobs = $evaluationJobs;
  }
  
  public function getEvaluationJobs()
  {
    return $this->evaluationJobs;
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


class_alias(GoogleCloudDatalabelingV1beta1ListEvaluationJobsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListEvaluationJobsResponse');
