<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunMetricLLMBasedMetricSpec extends \Google\Model
{
  
  public $additionalConfig;
  protected $judgeAutoraterConfigType = GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig::class;
  protected $judgeAutoraterConfigDataType = '';
  
  public $metricPromptTemplate;
  protected $predefinedRubricGenerationSpecType = GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec::class;
  protected $predefinedRubricGenerationSpecDataType = '';
  protected $rubricGenerationSpecType = GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec::class;
  protected $rubricGenerationSpecDataType = '';
  
  public $rubricGroupKey;
  
  public $systemInstruction;

  
  public function setAdditionalConfig($additionalConfig)
  {
    $this->additionalConfig = $additionalConfig;
  }
  
  public function getAdditionalConfig()
  {
    return $this->additionalConfig;
  }
  
  public function setJudgeAutoraterConfig(GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig $judgeAutoraterConfig)
  {
    $this->judgeAutoraterConfig = $judgeAutoraterConfig;
  }
  
  public function getJudgeAutoraterConfig()
  {
    return $this->judgeAutoraterConfig;
  }
  
  public function setMetricPromptTemplate($metricPromptTemplate)
  {
    $this->metricPromptTemplate = $metricPromptTemplate;
  }
  
  public function getMetricPromptTemplate()
  {
    return $this->metricPromptTemplate;
  }
  
  public function setPredefinedRubricGenerationSpec(GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec $predefinedRubricGenerationSpec)
  {
    $this->predefinedRubricGenerationSpec = $predefinedRubricGenerationSpec;
  }
  
  public function getPredefinedRubricGenerationSpec()
  {
    return $this->predefinedRubricGenerationSpec;
  }
  
  public function setRubricGenerationSpec(GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec $rubricGenerationSpec)
  {
    $this->rubricGenerationSpec = $rubricGenerationSpec;
  }
  
  public function getRubricGenerationSpec()
  {
    return $this->rubricGenerationSpec;
  }
  
  public function setRubricGroupKey($rubricGroupKey)
  {
    $this->rubricGroupKey = $rubricGroupKey;
  }
  
  public function getRubricGroupKey()
  {
    return $this->rubricGroupKey;
  }
  
  public function setSystemInstruction($systemInstruction)
  {
    $this->systemInstruction = $systemInstruction;
  }
  
  public function getSystemInstruction()
  {
    return $this->systemInstruction;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunMetricLLMBasedMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunMetricLLMBasedMetricSpec');
