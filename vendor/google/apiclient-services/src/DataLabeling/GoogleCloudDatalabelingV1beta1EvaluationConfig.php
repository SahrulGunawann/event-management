<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1EvaluationConfig extends \Google\Model
{
  protected $boundingBoxEvaluationOptionsType = GoogleCloudDatalabelingV1beta1BoundingBoxEvaluationOptions::class;
  protected $boundingBoxEvaluationOptionsDataType = '';

  
  public function setBoundingBoxEvaluationOptions(GoogleCloudDatalabelingV1beta1BoundingBoxEvaluationOptions $boundingBoxEvaluationOptions)
  {
    $this->boundingBoxEvaluationOptions = $boundingBoxEvaluationOptions;
  }
  
  public function getBoundingBoxEvaluationOptions()
  {
    return $this->boundingBoxEvaluationOptions;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1EvaluationConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1EvaluationConfig');
