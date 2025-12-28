<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunEvaluationConfig extends \Google\Collection
{
  protected $collection_key = 'rubricConfigs';
  protected $autoraterConfigType = GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig::class;
  protected $autoraterConfigDataType = '';
  protected $metricsType = GoogleCloudAiplatformV1EvaluationRunMetric::class;
  protected $metricsDataType = 'array';
  protected $outputConfigType = GoogleCloudAiplatformV1EvaluationRunEvaluationConfigOutputConfig::class;
  protected $outputConfigDataType = '';
  protected $promptTemplateType = GoogleCloudAiplatformV1EvaluationRunEvaluationConfigPromptTemplate::class;
  protected $promptTemplateDataType = '';
  protected $rubricConfigsType = GoogleCloudAiplatformV1EvaluationRubricConfig::class;
  protected $rubricConfigsDataType = 'array';

  
  public function setAutoraterConfig(GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig $autoraterConfig)
  {
    $this->autoraterConfig = $autoraterConfig;
  }
  
  public function getAutoraterConfig()
  {
    return $this->autoraterConfig;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setOutputConfig(GoogleCloudAiplatformV1EvaluationRunEvaluationConfigOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
  
  public function setPromptTemplate(GoogleCloudAiplatformV1EvaluationRunEvaluationConfigPromptTemplate $promptTemplate)
  {
    $this->promptTemplate = $promptTemplate;
  }
  
  public function getPromptTemplate()
  {
    return $this->promptTemplate;
  }
  
  public function setRubricConfigs($rubricConfigs)
  {
    $this->rubricConfigs = $rubricConfigs;
  }
  
  public function getRubricConfigs()
  {
    return $this->rubricConfigs;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunEvaluationConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunEvaluationConfig');
