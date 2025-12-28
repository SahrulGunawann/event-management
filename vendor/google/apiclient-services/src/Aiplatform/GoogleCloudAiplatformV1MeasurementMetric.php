<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MeasurementMetric extends \Google\Model
{
  
  public $metricId;
  
  public $value;

  
  public function setMetricId($metricId)
  {
    $this->metricId = $metricId;
  }
  
  public function getMetricId()
  {
    return $this->metricId;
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


class_alias(GoogleCloudAiplatformV1MeasurementMetric::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MeasurementMetric');
