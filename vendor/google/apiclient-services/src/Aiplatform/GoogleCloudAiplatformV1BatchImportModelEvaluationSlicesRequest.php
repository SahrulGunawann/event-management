<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchImportModelEvaluationSlicesRequest extends \Google\Collection
{
  protected $collection_key = 'modelEvaluationSlices';
  protected $modelEvaluationSlicesType = GoogleCloudAiplatformV1ModelEvaluationSlice::class;
  protected $modelEvaluationSlicesDataType = 'array';

  
  public function setModelEvaluationSlices($modelEvaluationSlices)
  {
    $this->modelEvaluationSlices = $modelEvaluationSlices;
  }
  
  public function getModelEvaluationSlices()
  {
    return $this->modelEvaluationSlices;
  }
}


class_alias(GoogleCloudAiplatformV1BatchImportModelEvaluationSlicesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchImportModelEvaluationSlicesRequest');
