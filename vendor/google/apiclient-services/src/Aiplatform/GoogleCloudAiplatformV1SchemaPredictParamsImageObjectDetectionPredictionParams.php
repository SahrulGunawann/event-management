<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictParamsImageObjectDetectionPredictionParams extends \Google\Model
{
  
  public $confidenceThreshold;
  
  public $maxPredictions;

  
  public function setConfidenceThreshold($confidenceThreshold)
  {
    $this->confidenceThreshold = $confidenceThreshold;
  }
  
  public function getConfidenceThreshold()
  {
    return $this->confidenceThreshold;
  }
  
  public function setMaxPredictions($maxPredictions)
  {
    $this->maxPredictions = $maxPredictions;
  }
  
  public function getMaxPredictions()
  {
    return $this->maxPredictions;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictParamsImageObjectDetectionPredictionParams::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictParamsImageObjectDetectionPredictionParams');
