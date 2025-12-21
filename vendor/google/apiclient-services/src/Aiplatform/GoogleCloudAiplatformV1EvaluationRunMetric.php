<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunMetric extends \Google\Model
{
  protected $llmBasedMetricSpecType = GoogleCloudAiplatformV1EvaluationRunMetricLLMBasedMetricSpec::class;
  protected $llmBasedMetricSpecDataType = '';
  
  public $metric;
  protected $metricConfigType = GoogleCloudAiplatformV1Metric::class;
  protected $metricConfigDataType = '';
  protected $predefinedMetricSpecType = GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec::class;
  protected $predefinedMetricSpecDataType = '';
  protected $rubricBasedMetricSpecType = GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpec::class;
  protected $rubricBasedMetricSpecDataType = '';

  
  public function setLlmBasedMetricSpec(GoogleCloudAiplatformV1EvaluationRunMetricLLMBasedMetricSpec $llmBasedMetricSpec)
  {
    $this->llmBasedMetricSpec = $llmBasedMetricSpec;
  }
  
  public function getLlmBasedMetricSpec()
  {
    return $this->llmBasedMetricSpec;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setMetricConfig(GoogleCloudAiplatformV1Metric $metricConfig)
  {
    $this->metricConfig = $metricConfig;
  }
  
  public function getMetricConfig()
  {
    return $this->metricConfig;
  }
  
  public function setPredefinedMetricSpec(GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec $predefinedMetricSpec)
  {
    $this->predefinedMetricSpec = $predefinedMetricSpec;
  }
  
  public function getPredefinedMetricSpec()
  {
    return $this->predefinedMetricSpec;
  }
  
  public function setRubricBasedMetricSpec(GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpec $rubricBasedMetricSpec)
  {
    $this->rubricBasedMetricSpec = $rubricBasedMetricSpec;
  }
  
  public function getRubricBasedMetricSpec()
  {
    return $this->rubricBasedMetricSpec;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunMetric::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunMetric');
