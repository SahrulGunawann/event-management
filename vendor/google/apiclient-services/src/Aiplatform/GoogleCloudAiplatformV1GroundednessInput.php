<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundednessInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1GroundednessInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1GroundednessSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1GroundednessInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1GroundednessSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1GroundednessInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundednessInput');
