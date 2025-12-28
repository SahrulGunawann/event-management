<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1MeasurementMetric extends \Google\Model
{
  
  public $metric;
  
  public $value;

  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudMlV1MeasurementMetric::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1MeasurementMetric');
