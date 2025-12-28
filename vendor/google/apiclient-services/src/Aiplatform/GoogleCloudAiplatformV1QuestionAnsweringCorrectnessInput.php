<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1QuestionAnsweringCorrectnessSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1QuestionAnsweringCorrectnessSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QuestionAnsweringCorrectnessInput');
