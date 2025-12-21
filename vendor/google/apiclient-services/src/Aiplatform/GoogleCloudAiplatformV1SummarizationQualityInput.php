<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SummarizationQualityInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1SummarizationQualityInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1SummarizationQualitySpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1SummarizationQualityInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1SummarizationQualitySpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1SummarizationQualityInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SummarizationQualityInput');
