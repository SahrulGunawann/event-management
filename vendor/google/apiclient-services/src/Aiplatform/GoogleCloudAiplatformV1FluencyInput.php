<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FluencyInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1FluencyInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1FluencySpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1FluencyInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1FluencySpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1FluencyInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FluencyInput');
