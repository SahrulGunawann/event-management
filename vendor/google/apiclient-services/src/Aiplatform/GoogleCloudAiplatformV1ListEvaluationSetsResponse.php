<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListEvaluationSetsResponse extends \Google\Collection
{
  protected $collection_key = 'evaluationSets';
  protected $evaluationSetsType = GoogleCloudAiplatformV1EvaluationSet::class;
  protected $evaluationSetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEvaluationSets($evaluationSets)
  {
    $this->evaluationSets = $evaluationSets;
  }
  
  public function getEvaluationSets()
  {
    return $this->evaluationSets;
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


class_alias(GoogleCloudAiplatformV1ListEvaluationSetsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListEvaluationSetsResponse');
