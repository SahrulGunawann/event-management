<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Measurement extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $elapsedTime;
  protected $metricsType = GoogleCloudMlV1MeasurementMetric::class;
  protected $metricsDataType = 'array';
  
  public $stepCount;

  
  public function setElapsedTime($elapsedTime)
  {
    $this->elapsedTime = $elapsedTime;
  }
  
  public function getElapsedTime()
  {
    return $this->elapsedTime;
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


class_alias(GoogleCloudMlV1Measurement::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Measurement');
