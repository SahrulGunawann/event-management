<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportModelEvaluationRequest extends \Google\Model
{
  protected $modelEvaluationType = GoogleCloudAiplatformV1ModelEvaluation::class;
  protected $modelEvaluationDataType = '';

  
  public function setModelEvaluation(GoogleCloudAiplatformV1ModelEvaluation $modelEvaluation)
  {
    $this->modelEvaluation = $modelEvaluation;
  }
  
  public function getModelEvaluation()
  {
    return $this->modelEvaluation;
  }
}


class_alias(GoogleCloudAiplatformV1ImportModelEvaluationRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportModelEvaluationRequest');
