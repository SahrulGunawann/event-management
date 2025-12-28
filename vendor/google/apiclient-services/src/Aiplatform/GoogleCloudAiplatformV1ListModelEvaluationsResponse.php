<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListModelEvaluationsResponse extends \Google\Collection
{
  protected $collection_key = 'modelEvaluations';
  protected $modelEvaluationsType = GoogleCloudAiplatformV1ModelEvaluation::class;
  protected $modelEvaluationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setModelEvaluations($modelEvaluations)
  {
    $this->modelEvaluations = $modelEvaluations;
  }
  
  public function getModelEvaluations()
  {
    return $this->modelEvaluations;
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


class_alias(GoogleCloudAiplatformV1ListModelEvaluationsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListModelEvaluationsResponse');
