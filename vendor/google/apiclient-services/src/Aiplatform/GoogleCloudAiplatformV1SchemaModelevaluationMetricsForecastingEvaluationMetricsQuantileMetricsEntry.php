<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsForecastingEvaluationMetricsQuantileMetricsEntry extends \Google\Model
{
  
  public $observedQuantile;
  
  public $quantile;
  
  public $scaledPinballLoss;

  public function setObservedQuantile($observedQuantile)
  {
    $this->observedQuantile = $observedQuantile;
  }
  public function getObservedQuantile()
  {
    return $this->observedQuantile;
  }
  public function setQuantile($quantile)
  {
    $this->quantile = $quantile;
  }
  public function getQuantile()
  {
    return $this->quantile;
  }
  
  public function setScaledPinballLoss($scaledPinballLoss)
  {
    $this->scaledPinballLoss = $scaledPinballLoss;
  }
  
  public function getScaledPinballLoss()
  {
    return $this->scaledPinballLoss;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsForecastingEvaluationMetricsQuantileMetricsEntry::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsForecastingEvaluationMetricsQuantileMetricsEntry');
