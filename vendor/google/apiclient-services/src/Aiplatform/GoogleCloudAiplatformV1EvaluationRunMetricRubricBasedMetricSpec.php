<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpec extends \Google\Model
{
  protected $inlineRubricsType = GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpecRepeatedRubrics::class;
  protected $inlineRubricsDataType = '';
  protected $judgeAutoraterConfigType = GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig::class;
  protected $judgeAutoraterConfigDataType = '';
  
  public $metricPromptTemplate;
  protected $rubricGenerationSpecType = GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec::class;
  protected $rubricGenerationSpecDataType = '';
  
  public $rubricGroupKey;

  
  public function setInlineRubrics(GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpecRepeatedRubrics $inlineRubrics)
  {
    $this->inlineRubrics = $inlineRubrics;
  }
  
  public function getInlineRubrics()
  {
    return $this->inlineRubrics;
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
}


class_alias(GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpec');
