<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MetricxInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1MetricxInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1MetricxSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1MetricxInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1MetricxSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1MetricxInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MetricxInput');
