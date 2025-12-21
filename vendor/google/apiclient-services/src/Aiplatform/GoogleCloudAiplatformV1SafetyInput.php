<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SafetyInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1SafetyInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1SafetySpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1SafetyInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1SafetySpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1SafetyInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SafetyInput');
