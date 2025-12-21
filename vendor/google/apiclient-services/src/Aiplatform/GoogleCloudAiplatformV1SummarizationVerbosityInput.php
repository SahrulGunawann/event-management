<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SummarizationVerbosityInput extends \Google\Model
{
  protected $instanceType = GoogleCloudAiplatformV1SummarizationVerbosityInstance::class;
  protected $instanceDataType = '';
  protected $metricSpecType = GoogleCloudAiplatformV1SummarizationVerbositySpec::class;
  protected $metricSpecDataType = '';

  
  public function setInstance(GoogleCloudAiplatformV1SummarizationVerbosityInstance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMetricSpec(GoogleCloudAiplatformV1SummarizationVerbositySpec $metricSpec)
  {
    $this->metricSpec = $metricSpec;
  }
  
  public function getMetricSpec()
  {
    return $this->metricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1SummarizationVerbosityInput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SummarizationVerbosityInput');
