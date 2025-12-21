<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PairwiseMetricInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1PairwiseMetricInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1PairwiseMetricSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1PairwiseMetricInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1PairwiseMetricSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1PairwiseMetricInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PairwiseMetricInput');
