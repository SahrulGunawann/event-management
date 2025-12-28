<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictParamsVideoObjectTrackingPredictionParams extends \Google\Model
{
  
  public $confidenceThreshold;
  
  public $maxPredictions;
  
  public $minBoundingBoxSize;

  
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
  
  public function setMinBoundingBoxSize($minBoundingBoxSize)
  {
    $this->minBoundingBoxSize = $minBoundingBoxSize;
  }
  
  public function getMinBoundingBoxSize()
  {
    return $this->minBoundingBoxSize;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictParamsVideoObjectTrackingPredictionParams::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictParamsVideoObjectTrackingPredictionParams');
