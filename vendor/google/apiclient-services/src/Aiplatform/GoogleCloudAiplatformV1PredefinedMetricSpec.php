<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PredefinedMetricSpec extends \Google\Model
{
  
  public $metricSpecName;
  
  public $metricSpecParameters;

  
  public function setMetricSpecName($metricSpecName)
  {
    $this->metricSpecName = $metricSpecName;
  }
  
  public function getMetricSpecName()
  {
    return $this->metricSpecName;
  }
  
  public function setMetricSpecParameters($metricSpecParameters)
  {
    $this->metricSpecParameters = $metricSpecParameters;
  }
  
  public function getMetricSpecParameters()
  {
    return $this->metricSpecParameters;
  }
}


class_alias(GoogleCloudAiplatformV1PredefinedMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PredefinedMetricSpec');
