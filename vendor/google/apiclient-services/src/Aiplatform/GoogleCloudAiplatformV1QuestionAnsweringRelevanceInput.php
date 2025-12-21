<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QuestionAnsweringRelevanceInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1QuestionAnsweringRelevanceInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1QuestionAnsweringRelevanceSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1QuestionAnsweringRelevanceInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1QuestionAnsweringRelevanceSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1QuestionAnsweringRelevanceInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QuestionAnsweringRelevanceInput');
