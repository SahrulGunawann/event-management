<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CoherenceInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1CoherenceInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1CoherenceSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1CoherenceInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1CoherenceSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1CoherenceInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CoherenceInput');
