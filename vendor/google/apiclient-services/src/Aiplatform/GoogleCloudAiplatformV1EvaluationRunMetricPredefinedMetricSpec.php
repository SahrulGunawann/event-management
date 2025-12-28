<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec extends \Google\Model
{
  
  public $metricSpecName;
  
  public $parameters;

  
  public function setMetricSpecName($metricSpecName)
  {
    $this->metricSpecName = $metricSpecName;
  }
  
  public function getMetricSpecName()
  {
    return $this->metricSpecName;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec');
