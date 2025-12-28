<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictParamsImageSegmentationPredictionParams extends \Google\Model
{
  
  public $confidenceThreshold;

  
  public function setConfidenceThreshold($confidenceThreshold)
  {
    $this->confidenceThreshold = $confidenceThreshold;
  }
  
  public function getConfidenceThreshold()
  {
    return $this->confidenceThreshold;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictParamsImageSegmentationPredictionParams::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictParamsImageSegmentationPredictionParams');
