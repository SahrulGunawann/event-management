<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualitySpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualitySpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PairwiseQuestionAnsweringQualityInput');
