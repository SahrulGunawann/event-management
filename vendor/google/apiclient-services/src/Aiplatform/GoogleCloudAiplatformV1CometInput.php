<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CometInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1CometInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1CometSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1CometInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1CometSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1CometInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CometInput');
