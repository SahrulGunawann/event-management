<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictParamsVideoClassificationPredictionParams extends \Google\Model
{
  
  public $confidenceThreshold;
  
  public $maxPredictions;
  
  public $oneSecIntervalClassification;
  
  public $segmentClassification;
  
  public $shotClassification;

  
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
  
  public function setOneSecIntervalClassification($oneSecIntervalClassification)
  {
    $this->oneSecIntervalClassification = $oneSecIntervalClassification;
  }
  
  public function getOneSecIntervalClassification()
  {
    return $this->oneSecIntervalClassification;
  }
  
  public function setSegmentClassification($segmentClassification)
  {
    $this->segmentClassification = $segmentClassification;
  }
  
  public function getSegmentClassification()
  {
    return $this->segmentClassification;
  }
  
  public function setShotClassification($shotClassification)
  {
    $this->shotClassification = $shotClassification;
  }
  
  public function getShotClassification()
  {
    return $this->shotClassification;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictParamsVideoClassificationPredictionParams::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictParamsVideoClassificationPredictionParams');
