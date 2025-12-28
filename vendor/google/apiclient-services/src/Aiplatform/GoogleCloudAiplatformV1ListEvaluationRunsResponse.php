<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListEvaluationRunsResponse extends \Google\Collection
{
  protected $collection_key = 'evaluationRuns';
  protected $evaluationRunsType = GoogleCloudAiplatformV1EvaluationRun::class;
  protected $evaluationRunsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEvaluationRuns($evaluationRuns)
  {
    $this->evaluationRuns = $evaluationRuns;
  }
  
  public function getEvaluationRuns()
  {
    return $this->evaluationRuns;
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


class_alias(GoogleCloudAiplatformV1ListEvaluationRunsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListEvaluationRunsResponse');
