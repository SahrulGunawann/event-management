<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SummarizationHelpfulnessInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1SummarizationHelpfulnessInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1SummarizationHelpfulnessSpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1SummarizationHelpfulnessInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1SummarizationHelpfulnessSpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1SummarizationHelpfulnessInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SummarizationHelpfulnessInput');
