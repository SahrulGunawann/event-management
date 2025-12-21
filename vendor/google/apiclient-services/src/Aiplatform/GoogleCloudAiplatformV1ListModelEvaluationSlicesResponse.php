<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListModelEvaluationSlicesResponse extends \Google\Collection
{
  protected $collection_key = 'modelEvaluationSlices';
  protected $modelEvaluationSlicesType = GoogleCloudAiplatformV1ModelEvaluationSlice::class;
  protected $modelEvaluationSlicesDataType = 'array';
  
  public $nextPageToken;

  
  public function setModelEvaluationSlices($modelEvaluationSlices)
  {
    $this->modelEvaluationSlices = $modelEvaluationSlices;
  }
  
  public function getModelEvaluationSlices()
  {
    return $this->modelEvaluationSlices;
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


class_alias(GoogleCloudAiplatformV1ListModelEvaluationSlicesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListModelEvaluationSlicesResponse');
