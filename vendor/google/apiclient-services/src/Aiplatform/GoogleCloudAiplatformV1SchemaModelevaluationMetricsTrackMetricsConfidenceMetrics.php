<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsTrackMetricsConfidenceMetrics extends \Google\Model
{
  
  public $boundingBoxIou;
  
  public $confidenceThreshold;
  
  public $mismatchRate;
  
  public $trackingPrecision;
  
  public $trackingRecall;

  
  public function setBoundingBoxIou($boundingBoxIou)
  {
    $this->boundingBoxIou = $boundingBoxIou;
  }
  
  public function getBoundingBoxIou()
  {
    return $this->boundingBoxIou;
  }
  
  public function setConfidenceThreshold($confidenceThreshold)
  {
    $this->confidenceThreshold = $confidenceThreshold;
  }
  
  public function getConfidenceThreshold()
  {
    return $this->confidenceThreshold;
  }
  
  public function setMismatchRate($mismatchRate)
  {
    $this->mismatchRate = $mismatchRate;
  }
  
  public function getMismatchRate()
  {
    return $this->mismatchRate;
  }
  
  public function setTrackingPrecision($trackingPrecision)
  {
    $this->trackingPrecision = $trackingPrecision;
  }
  
  public function getTrackingPrecision()
  {
    return $this->trackingPrecision;
  }
  
  public function setTrackingRecall($trackingRecall)
  {
    $this->trackingRecall = $trackingRecall;
  }
  
  public function getTrackingRecall()
  {
    return $this->trackingRecall;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsTrackMetricsConfidenceMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsTrackMetricsConfidenceMetrics');
