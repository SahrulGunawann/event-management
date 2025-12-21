<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PairwiseSummarizationQualityInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1PairwiseSummarizationQualityInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1PairwiseSummarizationQualitySpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1PairwiseSummarizationQualityInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1PairwiseSummarizationQualitySpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1PairwiseSummarizationQualityInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PairwiseSummarizationQualityInput');
