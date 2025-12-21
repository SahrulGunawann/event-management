<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Measurement extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $elapsedDuration;
  protected $metricsType = GoogleCloudAiplatformV1MeasurementMetric::class;
  protected $metricsDataType = 'array';
  
  public $stepCount;

  
  public function setElapsedDuration($elapsedDuration)
  {
    $this->elapsedDuration = $elapsedDuration;
  }
  
  public function getElapsedDuration()
  {
    return $this->elapsedDuration;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setStepCount($stepCount)
  {
    $this->stepCount = $stepCount;
  }
  
  public function getStepCount()
  {
    return $this->stepCount;
  }
}


class_alias(GoogleCloudAiplatformV1Measurement::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Measurement');
