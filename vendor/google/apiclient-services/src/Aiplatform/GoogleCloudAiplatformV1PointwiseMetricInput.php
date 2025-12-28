<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PointwiseMetricInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1PointwiseMetricInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1PointwiseMetricSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1PointwiseMetricInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1PointwiseMetricSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1PointwiseMetricInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PointwiseMetricInput');
