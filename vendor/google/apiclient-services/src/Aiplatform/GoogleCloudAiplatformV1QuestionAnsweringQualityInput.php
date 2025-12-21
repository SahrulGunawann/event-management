<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QuestionAnsweringQualityInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1QuestionAnsweringQualityInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1QuestionAnsweringQualitySpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1QuestionAnsweringQualityInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1QuestionAnsweringQualitySpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1QuestionAnsweringQualityInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QuestionAnsweringQualityInput');
